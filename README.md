qencode-api-php-client
====================
PHP library for interacting with the Qencode API.

### Installation

   Get composer, run this in your project directory:
```bash
    curl -sS https://getcomposer.org/installer | php
```

   Create composer.json under the root of your project with the following instructions:
```json
    {
      "require": {
        "qencode/api-client": "1.13.*"
      }
    }
``` 
Run composer:
```bash
    php composer.phar install
```

Include vendor/autoload.php:
```php
   require 'vendor/autoload.php';
```

If you don't use composer, use autoload.php located in the root of the repo:
```php
   require_once __DIR__ . '/../autoload.php';
```

### Usage

Instantiate Qencode API Client:
```php
   $q = new QencodeApiClient($apiKey);
```
    

Create a new job:

```php
   $task = $q->createTask(); 
   $task->start($transcodingProfileId, $video_url);
```

Query an existing job:

```php
    $response = $task->getStatus();
```

### Certificates

The client checks the server's HTTPS certificate and host name, and this check cannot be turned off. It uses the CA certificates that PHP's cURL extension is set up with (`curl.cainfo` in `php.ini`, or the system default). On Windows you may have to set `curl.cainfo` yourself.

If a proxy signs your HTTPS traffic with its own certificate, pass a PEM file with its CA certificate as the fourth argument. The file can replace the default list, so include the public CA certificates too if some requests do not go through that proxy:
```php
   $q = new QencodeApiClient($apiKey, null, null, '/path/to/ca.pem');
```

## Copyright
Copyright 2018 Qencode, Inc.