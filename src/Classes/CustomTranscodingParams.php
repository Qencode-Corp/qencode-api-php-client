<?php

namespace Qencode\Classes;

// PHP 8.2+: the API accepts more parameters than are declared here, so setting others stays allowed.
#[\AllowDynamicProperties]
class CustomTranscodingParams {
    /**
     * Source video URI. Can be http(s) url or tus uri
     * @var string
     */
    public $source;

    /**
     * A list of objects, each describing params for a single output video stream (MP4, WEBM, HLS or MPEG-DASH).
     * @var Format
     */
    public $format;

    /**
     * An endpoint address to accept a webhook notification on job events
     * @var string
     */
    public $callback_url;

    /** @var StitchVideoItem[] The list of URIs for multiple source videos to be stitched together */
    public $stitch;

    /** @var int Enables callbacks on the subtask level */
    public $use_subtask_callback;

    /** @var int Retries the transcoding job if the initial job ends with an error */
    public $retry_on_error;

    /** @var int Enables upscaling */
    public $upscale;

    /** @var bool Enables audio bitrate upscaling */
    public $audio_upscale;

    /** @var int Encoding system version */
    public $encoder_version;

    /** @var int Allows processing of ARRIRAW (MXF) sources */
    public $allow_convert_mxf;

    /** @var int Saves the intermediate ProRes file of an ARRIRAW source */
    public $save_mxf;

    /** @var object VPN gateway (IPSec) configuration for downloading the source from a private network */
    public $vpn;
}