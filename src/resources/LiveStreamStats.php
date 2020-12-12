<?php

namespace JCIT\wowza\resources;

/**
 * Class LiveStreamStats
 * @package JCIT\wowza\resources
 */
class LiveStreamStats extends BaseResource
{
    /**
     * @var \stdClass
     */
    public $audio_codec;

    /**
     * @var \stdClass
     */
    public $bits_in_rate;

    /**
     * @var \stdClass
     */
    public $bits_out_rate;

    /**
     * @var \stdClass
     */
    public $bytes_in_rate;

    /**
     * @var \stdClass
     */
    public $configured_bytes_out_rate;

    /**
     * @var \stdClass
     */
    public $connected;

    /**
     * @var \stdClass
     */
    public $frame_rate;

    /**
     * @var \stdClass
     */
    public $frame_size;

    /**
     * @var \stdClass
     */
    public $height;

    /**
     * @var \stdClass
     */
    public $keyframe_interval;

    /**
     * @var \stdClass
     */
    public $unique_views;

    /**
     * @var \stdClass
     */
    public $video_codec;

    /**
     * @var \stdClass
     */
    public $width;
}
