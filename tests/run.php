<?php
/**
 * Tests without dependencies, an API key or the real API. Run: php tests/run.php
 * Needs the curl and openssl extensions and the openssl command.
 */
use Qencode\Classes\CustomTranscodingParams;
use Qencode\Classes\Destination;
use Qencode\Classes\Format;
use Qencode\Classes\Libx264_VideoCodecParameters;
use Qencode\Classes\Stream;
use Qencode\Classes\TranscodingTaskCollection;
use Qencode\Exceptions\QencodeException;
use Qencode\QencodeApiClient;

// Any notice, warning or deprecation fails the test it happens in
error_reporting(-1);
set_error_handler(function ($level, $message, $file, $line) {
    if (error_reporting() & $level) {
        throw new ErrorException($message, 0, $level, $file, $line);
    }
});

require __DIR__ . '/../autoload.php';

const KEY = 'fake-key-for-tests';

$dir = sys_get_temp_dir() . '/qencode-php-' . getmypid();
mkdir($dir);
$servers = array();
register_shutdown_function(function () use ($dir, &$servers) {
    foreach ($servers as $server) {
        proc_terminate($server);
    }
    array_map('unlink', glob($dir . '/*'));
    rmdir($dir);
});

function same($expected, $actual, $what) {
    if ($expected !== $actual) {
        throw new Exception("$what: expected " . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

function start_server($log, $pem = null) {
    global $servers;
    touch($log);
    $command = 'exec ' . escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/server.php') . ' ' . escapeshellarg($log);
    if ($pem) {
        $command .= ' ' . escapeshellarg($pem);
    }
    $servers[] = proc_open($command, array(1 => array('pipe', 'w')), $pipes);
    $port = (int)fgets($pipes[1]);
    if (!$port) {
        throw new Exception('The fake server did not start');
    }
    return $port;
}

function requests($log) {
    return array_map(function ($line) {
        return json_decode($line, true);
    }, file($log, FILE_IGNORE_NEW_LINES));
}

/** Runs $call and checks that cURL refuses the certificate before anything, such as the key, is sent */
function refused($call, $log) {
    $before = count(requests($log));
    try {
        $call();
    } catch (QencodeException $e) {
        // 60: certificate not trusted, 51: wrong host name in cURL before 7.62
        same(true, in_array($e->getCode(), array(51, 60)), 'cURL error code ' . $e->getCode() . ' ' . $e->getMessage());
        same($before, count(requests($log)), 'requests that reached the server');
        return;
    }
    throw new Exception('The certificate was accepted');
}

// A self-signed certificate for "localhost" only, so 127.0.0.1 is a wrong host name
file_put_contents($dir . '/openssl.cnf', "[req]\ndistinguished_name=dn\nx509_extensions=ext\nprompt=no\n[dn]\nCN=localhost\n"
    . "[ext]\nsubjectAltName=DNS:localhost\nbasicConstraints=critical,CA:TRUE\n");
exec('openssl req -x509 -newkey rsa:2048 -nodes -sha256 -days 2 -config ' . escapeshellarg($dir . '/openssl.cnf')
    . ' -keyout ' . escapeshellarg($dir . '/key.pem') . ' -out ' . escapeshellarg($dir . '/ca.pem') . ' 2>&1', $output, $code);
same(0, $code, 'openssl: ' . implode("\n", $output));
file_put_contents($dir . '/server.pem', file_get_contents($dir . '/ca.pem') . file_get_contents($dir . '/key.pem'));

$ca = $dir . '/ca.pem';
$httpLog = $dir . '/http.log';
$httpsLog = $dir . '/https.log';
$http = 'http://localhost:' . start_server($httpLog);
$httpsPort = start_server($httpsLog, $dir . '/server.pem');
$https = 'https://localhost:' . $httpsPort;

$tests = array();

$tests['a self-signed certificate is refused'] = function () use ($https, $httpsLog) {
    refused(function () use ($https) {
        new QencodeApiClient(KEY, $https);
    }, $httpsLog);
};

$tests['the same certificate is accepted when its CA file is given'] = function () use ($https, $ca) {
    $client = new QencodeApiClient(KEY, $https, null, $ca);
    same('task1', $client->createTask()->getTaskToken(), 'task token');
};

$tests['a wrong host name is refused even with the CA file'] = function () use ($httpsPort, $httpsLog, $ca) {
    refused(function () use ($httpsPort, $ca) {
        new QencodeApiClient(KEY, 'https://127.0.0.1:' . $httpsPort, null, $ca);
    }, $httpsLog);
};

$tests['the v1.1 host lookup checks the certificate too'] = function () use ($https, $httpsLog, $ca) {
    refused(function () use ($https) {
        new QencodeApiClient(KEY, $https, 'v1.1');
    }, $httpsLog);
    $client = new QencodeApiClient(KEY, $https, 'v1.1', $ca);
    same($https, $client->url, 'url from the lookup');
};

$tests['a missing CA file gives a clear error'] = function () use ($https, $dir) {
    foreach (array($dir . '/missing.pem', '') as $file) {
        try {
            new QencodeApiClient(KEY, $https, null, $file);
        } catch (QencodeException $e) {
            same('CA certificate file not found or not readable: ' . $file, $e->getMessage(), 'message');
            continue;
        }
        throw new Exception('No exception for "' . $file . '"');
    }
};

$tests['typed params are sent without PHP warnings'] = function () use ($http, $httpLog) {
    $stream = new Stream();
    $stream->height = 240;
    $stream->width = 426;
    $stream->quality = 0;
    $stream->video_codec_parameters = new Libx264_VideoCodecParameters();
    $stream->video_codec_parameters->preset = 'slow';
    $stream->video_codec_parameters->{'tile-columns'} = 2; // cannot be declared in PHP
    $format = new Format();
    $format->output = 'advanced_hls';
    $format->resolution = 720;
    $format->some_future_parameter = 1;
    $format->destination = new Destination();
    $format->destination->url = 's3://example.com/bucket';
    $format->destination->acl = 'private';
    $format->stream = array($stream);
    $params = new CustomTranscodingParams();
    $params->encoder_version = 2;
    $params->format = array($format);

    foreach (array(array($stream, 'height'), array($format, 'height'), array($params, 'stitch')) as $property) {
        same(true, property_exists(get_class($property[0]), $property[1]), $property[1] . ' is declared');
    }

    $task = (new QencodeApiClient(KEY, $http))->createTask();
    $task->AddStitchVideoItem('https://example.com/1.mp4');
    $task->AddStitchVideoItem('https://example.com/2.mp4')->duration = 5;
    $task->startCustom($params, 'payload');

    $requests = requests($httpLog);
    $request = end($requests);
    parse_str($request['body'], $sent);
    same('/v1/start_encode2', $request['path'], 'path');
    // Loose comparison: the order of the keys does not matter. Parameters that are not set must not be sent.
    $expected = array('query' => array(
        'encoder_version' => 2,
        'format' => array(array(
            'output' => 'advanced_hls',
            'resolution' => 720,
            'some_future_parameter' => 1,
            'destination' => array('url' => 's3://example.com/bucket', 'acl' => 'private'),
            'stream' => array(array(
                'height' => 240,
                'width' => 426,
                'quality' => 0,
                'video_codec_parameters' => array('preset' => 'slow', 'tile-columns' => 2),
            )),
        )),
        'stitch' => array(
            array('url' => 'https://example.com/1.mp4'),
            array('url' => 'https://example.com/2.mp4', 'duration' => 5),
        ),
    ));
    if ($expected != json_decode($sent['query'], true)) {
        throw new Exception('Wrong query: ' . $sent['query']);
    }
};

$tests['batch status sends every token and returns every status'] = function () use ($http, $httpLog) {
    $client = new QencodeApiClient(KEY, $http);
    $collection = new TranscodingTaskCollection($client);
    $tokens = array();
    $paths = array();
    // The fake server gives every second task another status url
    for ($i = 0; $i < 4; $i++) {
        $task = $client->createTask();
        $task->startCustom('{"query": {}}');
        $collection->add($task);
        $tokens[] = $task->getTaskToken();
        $paths[] = parse_url($task->getStatusUrl(), PHP_URL_PATH);
    }

    $result = $collection->getStatuses();
    $expected = array();
    foreach (array(0, 1) as $i) {
        $body = 'task_tokens%5B%5D=' . $tokens[$i] . '&task_tokens%5B%5D=' . $tokens[$i + 2];
        $expected[] = array('method' => 'POST', 'path' => $paths[$i], 'body' => $body);
    }
    same($expected, array_slice(requests($httpLog), -2), 'status requests');
    same(0, $result['error'], 'error');
    $found = array_keys($result['statuses']);
    sort($tokens);
    sort($found);
    same($tokens, $found, 'tokens in the result');
};

$tests['a removed task is left out of the batch status'] = function () use ($http, $httpLog) {
    $client = new QencodeApiClient(KEY, $http);
    $collection = new TranscodingTaskCollection($client);
    $tasks = array();
    // Tasks 0 and 2 share one status url, task 1 has another
    for ($i = 0; $i < 3; $i++) {
        $tasks[$i] = $client->createTask();
        $tasks[$i]->startCustom('{"query": {}}');
        $collection->add($tasks[$i]);
    }
    $collection->remove($tasks[2]);
    $collection->remove($tasks[1]);

    $before = count(requests($httpLog));
    $result = $collection->getStatuses();
    $sent = array_slice(requests($httpLog), $before);
    same(1, count($sent), 'status requests');
    same('task_tokens%5B%5D=' . $tasks[0]->getTaskToken(), $sent[0]['body'], 'tokens sent');
    same(array($tasks[0]->getTaskToken()), array_keys($result['statuses']), 'tokens in the result');
};

$curl = curl_version();
echo 'PHP ' . PHP_VERSION . ', cURL ' . $curl['version'] . ', ' . $curl['ssl_version'] . "\n";
$failed = 0;
foreach ($tests as $name => $test) {
    $e = null;
    try {
        $test();
        echo "ok   $name\n";
    } catch (Exception $e) {
    } catch (Throwable $e) { // PHP 7+ errors, such as TypeError
    }
    if ($e) {
        $failed++;
        echo "FAIL $name\n     " . get_class($e) . ': ' . $e->getMessage() . ' at ' . basename($e->getFile()) . ':' . $e->getLine() . "\n";
    }
}
echo count($tests) - $failed . ' passed, ' . $failed . " failed\n";
exit($failed ? 1 : 0);
