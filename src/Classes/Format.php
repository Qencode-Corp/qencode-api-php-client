<?php

namespace Qencode\Classes;

// PHP 8.2+: the API accepts more parameters than are declared here, so setting others stays allowed.
#[\AllowDynamicProperties]
class Format {

    /**
     * Output video format. Currently supported values are mp4, webm, advanced_hls, advanced_dash. Required.
     * @var string
     */
    public $output;

    /**
     * Output metadata version.
     * @var string
     */
    public $metadata_version;
    /**
     * Output video file extension (for MP4 - defaults to '.mp4', for WEBM - defaults to '.webm').
     * @var string
     */
    public $file_extension;

    /**
     * URI to store output video in. In case this value is not specified, video is temporarily stored on Qencode servers.
     * @var Destination
     */
    public $destination;

    /**
     * Segment duration to split media (in seconds). Defaults to 8.
     * @var int
     */
    public $segment_duration;

    /**
     * Contains a list of elements each describing a single view stream (e.g. for HLS format).
     * @var Stream
     */
    public $stream;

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

    /** @var float The start time within the source audio or video file, used with duration to create shorter clips */
    public $start_time;

    /** @var float The duration (in seconds) from the start_time, used for creating shorter audio or video clips */
    public $duration;

    /** @var string Size dimensions of the output video or image frame */
    public $size;

    /** @var int Width of the output video or image frame */
    public $width;

    /** @var int Height of the output video or image frame */
    public $height;

    /** @var int Output video frame smaller dimension in pixels */
    public $resolution;

    /** @var int Video rotation angle */
    public $rotate;

    /** @var float|string Output video aspect ratio */
    public $aspect_ratio;

    /** @var string Frame resize mode */
    public $resize_mode;

    /** @var int Specifies which internal scaling filter to use during video resizing operations */
    public $scale_version;

    /** @var string Output video frame rate */
    public $framerate;

    /** @var string Limits the output video frame rate to a specified maximum value without altering videos that already have a lower frame rate */
    public $framerate_limit;

    /** @var int Fixes frame count discrepancies when transcoding certain video files, particularly those exported from DaVinci Resolve */
    public $frame_match;

    /** @var int|string Output video keyframe interval */
    public $keyframe;

    /** @var int Allows to save the Closed Caption (CEA-608, CEA-708) embedded in the video stream in the original video */
    public $keep_sei;

    /** @var int Output video stream quality (CRF) */
    public $quality;

    /** @var int Output video stream bitrate (kbps) */
    public $bitrate;

    /** @var int Enables two pass mode */
    public $two_pass;

    /** @var string Output video pixel format */
    public $pix_format;

    /** @var int Specifies the packaging engine version to use during split to HLS or DASH */
    public $packager_version;

    /** @var string Output stream video codec */
    public $video_codec;

    /** @var string Video codec settings profile */
    public $profile;

    /** @var VideoCodecParameters Output stream video codec parameters */
    public $video_codec_parameters;

    /** @var string Specifies tag for output video stream */
    public $tag_video;

    /** @var int Enables HDR to SDR conversion mode */
    public $hdr_to_sdr;

    /** @var string Audio codec name */
    public $audio_codec;

    /** @var int Audio bitrate (kbps) */
    public $audio_bitrate;

    /** @var int Audio sample rate */
    public $audio_sample_rate;

    /** @var int Audio channels number */
    public $audio_channels_number;

    /** @var int Mutes the audio in the output */
    public $audio_mute;

    /** @var string Specifies mapping for audio channels */
    public $audio_pan;

    /** @var object|array Adds extra audio tracks to the output */
    public $add_audio_tracks;

    /** @var int Enables continuous playlist updates for HLS and DASH */
    public $refresh_playlist;

    /** @var string Custom master playlist filename for HLS/DASH outputs */
    public $playlist_name;

    /** @var int Enables #EXT-X-I-FRAMES-ONLY playlist for HLS */
    public $i_frames_only;

    /** @var int Creates HLS chunks in fMp4 */
    public $fmp4;

    /** @var int Creates m3u8 playlist in DASH output */
    public $create_m3u8_playlist;

    /** @var int Separates audio stream in HLS */
    public $separate_audio;

    /** @var int Puts all files of HLS output into a single folder */
    public $single_folder;

    /** @var float Thumbnail time */
    public $time;

    /** @var int Thumbnail frame number */
    public $frame_number;

    /** @var int Thumbnails interval */
    public $interval;

    /** @var string Thumbnail image format */
    public $image_format;

    /** @var int Enables sprite mode for thumbnails */
    public $sprite;

    /** @var int Specifies number of columns in a thumbnail sprite */
    public $columns;

    /** @var int Use nearest keyframes for thumbnail extraction instead of decoding arbitrary frames */
    public $stick_to_keyframes;

    /** @var int Total number of resulting thumbnails */
    public $total;

    /** @var object Closed captions configuration */
    public $subtitles;

    /** @var object|array Adds watermark / logo to a video output */
    public $logo;

    /** @var object Adds forensic watermark to a video output */
    public $forensic_watermark;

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

    /** @var string Identifier for managing and appending resolutions in sequential transcoding jobs */
    public $incremental_tag;

    /** @var object Widevine and Playready DRM encryption parameters */
    public $cenc_drm;

    /** @var object Fairplay DRM encryption parameters */
    public $fps_drm;

    /** @var object BuyDRM multi-DRM encryption parameters */
    public $buydrm_drm;

    /** @var object AES-128 encryption parameters */
    public $encryption;

    /** @var int Copy audio stream to output */
    public $audio_copy;

    /** @var int Copy video stream to output */
    public $video_copy;

    /** @var int Copy subtitles stream to output */
    public $subtitle_copy;

    /** @var int Copy metadata stream to output */
    public $metadata_copy;

    /** @var int Copy data streams to output */
    public $data_copy;

    /** @var int Copy chapters to output */
    public $chapters_copy;

    /** @var int Forces deinterlacing of the output video stream */
    public $deinterlace;

    /** @var int Save transcript for 'speech_to_text' output */
    public $transcript;

    /** @var string Transcript output file name */
    public $transcript_name;

    /** @var int Save json for 'speech_to_text' output */
    public $json;

    /** @var string Timestamps JSON output file name */
    public $json_name;

    /** @var int Save subtitles in SRT format for 'speech_to_text' and 'subtitles' outputs */
    public $srt;

    /** @var string SRT subtitles output file name */
    public $srt_name;

    /** @var int Save subtitles in VTT format for 'speech_to_text' and 'subtitles' outputs */
    public $vtt;

    /** @var string VTT subtitles output file name */
    public $vtt_name;

    /** @var string Specifies the processing mode for 'speech_to_text' and 'video_intelligence' outputs */
    public $mode;

    /** @var string Specifies a primary language for 'speech_to_text' output using ISO 639-1 format */
    public $language;

    /** @var int Enables voice isolation preprocessing before transcription */
    public $isolate_voice;

    /** @var int Enables speaker diarization */
    public $separate_speakers;

    /** @var int Enables word-level timestamp alignment */
    public $word_level_timestamps;

    /** @var int Enables per-segment confidence scores in the speech-to-text output */
    public $segments_scores;

    /** @var array List of target language codes (ISO 639-1) to translate the transcript into. One set of output files is generated per language */
    public $translate_languages;

    /** @var string Sets the name of resulting file that would be saved on storage */
    public $result_name;

    /** @var array List of user provided categories to use for categorization */
    public $categories;

    /** @var array List of user provided reasons to use in moderation */
    public $violation_reasons;

    /** @var string User provided prompt to be used in model's generation or search */
    public $prompt;

    /** @var string User provided link to image to use for search in video */
    public $media_prompt;

    /** @var int Used to limit returned results */
    public $search_rank_threshold;

    /** @var array Used to choose which part of video to search in */
    public $search_options;

    /** @var int Allows this output to soft-fail without causing an error to the transcoding job */
    public $allow_soft_fail;

    /** @var string Specifies the model for VMAF calculation */
    public $vmaf_model;

    /** @var string Distorted video URL for VMAF calculation */
    public $distorted;

    /** @var int Frame subsampling value */
    public $n_subsample;

    /** @var int Stop at the last frame of the shorter clip when generating vmaf output */
    public $shortest;

    /** @var int Calculates VMAF on keyframes only, for faster results on high-resolution video */
    public $fast;

    /** @var int Enables smart cropping */
    public $smart_crop;

    /** @var string Focus strategy */
    public $smart_crop_method;

    /** @var string Camera smoothing preset */
    public $smart_crop_mode;

    /** @var int Enables AI Upscaling */
    public $ai_upscale;

    /** @var string AI Upscaling quality tier */
    public $ai_upscale_mode;

    /** @var int Saves analyzed frames to destination folder */
    public $save_frames;

    /** @var int Enables automatic VR video detection and flattening to 2D */
    public $vr_mode;

    /** @var int Peak resolution */
    public $waveform_bits;

    /** @var object Applies a video filter, such as horizontal-to-vertical conversion or a raw ffmpeg filter */
    public $video_filters;

    /** @var int Preserves 360 (spherical) video metadata in the output */
    public $keep_360_metadata;

    /** @var object Specifies metadata attributes for 360 or VR180 video formats, including projection type, stereoscopic mode, and optional VR180 crop geometry */
    public $inject_360_metadata;
}