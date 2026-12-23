<?php
/**
 * Small fake API server for run.php. Prints its port, then writes every request to the log file as a JSON line.
 * Usage: php server.php <log file> [<PEM file with certificate and key, for HTTPS>]
 */
$log = $argv[1];
$pem = isset($argv[2]) ? $argv[2] : null;

$context = stream_context_create($pem ? array('ssl' => array('local_cert' => $pem, 'verify_peer' => false)) : array());
$server = stream_socket_server(
    ($pem ? 'ssl' : 'tcp') . '://127.0.0.1:0', $errno, $error, STREAM_SERVER_BIND | STREAM_SERVER_LISTEN, $context
);
if (!$server) {
    fwrite(STDERR, "Cannot start the server: $error\n");
    exit(1);
}
$port = substr(strrchr(stream_socket_get_name($server, false), ':'), 1);
$base = ($pem ? 'https' : 'http') . '://localhost:' . $port;
echo $port . "\n";

$tasks = 0;
while (true) {
    // Fails when the client refuses the certificate, which is expected
    $client = @stream_socket_accept($server, 60);
    if (!$client) {
        continue;
    }
    $line = fgets($client);
    if (!$line) {
        fclose($client);
        continue;
    }
    list($method, $path) = explode(' ', $line);
    $length = 0;
    while (($header = trim(fgets($client))) !== '') {
        if (stripos($header, 'Content-Length:') === 0) {
            $length = (int)substr($header, 15);
        }
        if (stripos($header, 'Expect:') === 0) {
            fwrite($client, "HTTP/1.1 100 Continue\r\n\r\n");
        }
    }
    $body = '';
    while (strlen($body) < $length && !feof($client)) {
        $body .= fread($client, $length - strlen($body));
    }
    file_put_contents($log, json_encode(array('method' => $method, 'path' => $path, 'body' => $body)) . "\n", FILE_APPEND);

    parse_str($body, $params);
    $response = array('error' => 0);
    if ($path == '/v1.1') {
        $response = 'localhost:' . $port;
    } elseif (substr($path, -13) == '/access_token') {
        $response['token'] = 'test-access-token';
    } elseif (substr($path, -12) == '/create_task') {
        $response['task_token'] = 'task' . (++$tasks);
    } elseif (substr($path, -14) == '/start_encode2') {
        // Every second task gets another status url
        $response['status_url'] = $base . (substr($params['task_token'], 4) % 2 ? '/odd' : '/even') . '/v1/status';
    } elseif (substr($path, -7) == '/status') {
        foreach ((array)$params['task_tokens'] as $token) {
            $response['statuses'][$token] = array('status' => 'completed', 'percent' => 100);
        }
    } else {
        $response = array('error' => 1, 'message' => 'Unknown path ' . $path);
    }
    $response = is_array($response) ? json_encode($response) : $response;
    fwrite($client, "HTTP/1.1 200 OK\r\nContent-Length: " . strlen($response) . "\r\nConnection: close\r\n\r\n" . $response);
    fclose($client);
}
