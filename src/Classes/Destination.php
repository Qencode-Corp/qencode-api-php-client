<?php

namespace Qencode\Classes;

// PHP 8.2+: the API accepts more parameters than are declared here, so setting others stays allowed.
#[\AllowDynamicProperties]
class Destination {
    /**
     * Destination bucket url, e.g. s3://example.com/bucket
     * @var string
     */
    public $url;

    /**
     * Access key
     * @var string
     */
    public $key;

    /**
     * Access secret
     * @var string
     */
    public $secret;

    /**
     * Permission settings for S3
     * For the list of available permissions see: https://docs.aws.amazon.com/AmazonS3/latest/dev/acl-overview.html#permissions
     * @var string
     */
    public $permissions;

    /**
     * S3 storage class
     * Use REDUCED_REDUNDANCY to reduce storage redundancy
     * @var string
     */
    public $storage_class;

    /** @var string Define the Access Control List (ACL) for an object when saving transcoding results to Amazon S3 */
    public $acl;

    /** @var string Sets the Cache-Control metadata for S3 storage */
    public $cache_control;

    /** @var int Enables FTP passive mode */
    public $is_passive;

    /** @var int Enables FTP over SSL (TLS) */
    public $use_tls;

    /** @var int TCP port for Aspera */
    public $tcp_port;

    /** @var int UDP port for Aspera */
    public $udp_port;
}