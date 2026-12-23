<?php

namespace Qencode\Classes;

// PHP 8.2+: the API accepts more parameters than are declared here, so setting others stays allowed.
#[\AllowDynamicProperties]
class Stream {
    /**
     * Output video frame size in pixels ("width"x"height"). Defaults to original frame size.
     * @var string
     */
    public $size;

    /**
     * Output stream video codec. Defaults to libx264. Possible values are: libx264, libx265, libvpx, libvpx-vp9.
     * @var string
     */
    public $video_codec;

    /**
     * Output video stream bitrate in kylobytes. Defaults to 512.
     * Note: don't specify bitrate unless you want constant bitrate for the video. To create variable bitrate use quality param.
     * @var string
     */
    public $bitrate;

    /**
     * Output video stream quality (aka Constant rate factor). Use this param to produce optimized videos with variable bitrate.
     * For H.264 the range is 0-51: where 0 is lossless and 51 is worst possible.
     * A lower value is a higher quality and a subjectively sane range is 18-28.
     * Consider 18 to be visually lossless or nearly so: it should look the same or nearly the same as the input but it isn't technically lossless.
     * @var int
     */
    public $quality;

    /**
     * Rotate video through specified degrees value. Possible values are 90, 180, 270.
     * @var int
     */
    public $rotate;

    /**
     * Output video frame rate. Defaults to original frame rate.
     * @var string
     */
    public $framerate;

    /**
     * Output video pixel format. Possible values are yuv420p, yuv422p, yuvj420p, yuvj422p. Defaults to yuv420p.
     * @var string
     */
    public $pix_format;

    /**
     * x264 video codec settings profile. Possible values are high, main, baseline. Defaults to main.
     * @var string
     */
    public $profile;

    /**
     * Output stream video codec parameters.
     * @var VideoCodecParameters
     */
    public $video_codec_parameters;

    /**
     * Keyframe period (in frames). Defaults to 90.
     * @var int
     */
    public $keyframe;

    /**
     * Segment duration to split media (in seconds). Defaults to 8.
     * @var int
     */
    public $segment_duration;

    /**
     * Specifies the start time (in seconds) in input video to begin transcoding from.
     * @var float
     */
    public $start_time;

    /**
     * Specifies duration of the video fragment (in seconds) to be transcoded.
     * @var float
     */
    public $duration;

    /**
     * Output file audio bitrate value in kylobytes. Defaults to 64.
     * @var int
     */
    public $audio_bitrate;

    /**
     * Output file audio sample rate. Defaults to 44100.
     * @var int
     */
    public $audio_sample_rate;

    /**
     * Output file audio channels number. Default value is 2.
     * @var int
     */
    public $audio_channels_number;

    /**
     * Output file audio codec name. Possible values are: aac, vorbis. Defaults to aac.
     * @var string
     */
    public $audio_codec;

    /**
     * Defaults to stereo
     * @var string
     */
    //public $downmix_mode;

    /**
     * Enables/Disables per-title encoding mode. Defaults to 0.
     * @var int
     */
    public $optimize_bitrate;

    /**
     * Limits the lowest CRF (quality) for Per-Title Encoding mode to the specified value.
     * Possible values: from 0 to 51. Defaults to 0
     * @var int
     */
    public $min_crf;

    /**
     * Limits the highest CRF (quality) for Per-Title Encoding mode to the specified value.
     * Possible values: from 0 to 51. Defaults to 0
     * @var int
     */
    public $max_crf;

    /**
     * Adjusts best CRF predicted for each scene with the specified value in Per-Title Encoding mode.
     * Should be integer in range -10..10. Defaults to 0
     * @var int
     */
    public $adjust_crf;

    /** @var int Width of the output video or image frame */
    public $width;

    /** @var int Height of the output video or image frame */
    public $height;

    /** @var int Output video frame smaller dimension in pixels */
    public $resolution;

    /** @var float|string Output video aspect ratio */
    public $aspect_ratio;

    /** @var string Frame resize mode */
    public $resize_mode;

    /** @var int Specifies which internal scaling filter to use during video resizing operations */
    public $scale_version;

    /** @var string Limits the output video frame rate to a specified maximum value without altering videos that already have a lower frame rate */
    public $framerate_limit;

    /** @var int Fixes frame count discrepancies when transcoding certain video files, particularly those exported from DaVinci Resolve */
    public $frame_match;

    /** @var int Allows to save the Closed Caption (CEA-608, CEA-708) embedded in the video stream in the original video */
    public $keep_sei;

    /** @var int Enables two pass mode */
    public $two_pass;

    /** @var string Specifies tag for output video stream */
    public $tag_video;

    /** @var int Enables HDR to SDR conversion mode */
    public $hdr_to_sdr;

    /** @var int Mutes the audio in the output */
    public $audio_mute;

    /** @var string Specifies mapping for audio channels */
    public $audio_pan;

    /** @var object|array Adds watermark / logo to a video output */
    public $logo;

    /** @var string YUV colorspace type */
    public $color_space;

    /** @var string YUV color range */
    public $color_range;

    /** @var string Color transfer characteristic */
    public $color_trc;

    /** @var string Chromaticity coordinates of the source primaries */
    public $color_primaries;

    /** @var string User tag value */
    public $tag;

    /** @var int Forces deinterlacing of the output video stream */
    public $deinterlace;

    /** @var string Custom chunklist name */
    public $chunklist_name;

    /** @var string Custom video chunks directory name */
    public $chunkdir_name;

    /** @var string Custom audio chunklist name (HLS only) */
    public $audio_chunklist_name;

    /** @var string Custom audio chunks directory name */
    public $audio_chunkdir_name;
}