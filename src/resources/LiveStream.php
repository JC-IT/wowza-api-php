<?php

namespace JCIT\wowza\resources;

/**
 * Class LiveStream
 * @package JCIT\wowza\resources
 */
class LiveStream extends BaseResource
{
    /**
     * @var int
     */
    public $aspect_ratio_height;

    /**
     * @var int
     */
    public $aspect_ratio_width;

    /**
     * @var string
     */
    public $billing_mode;

    /**
     * @var string
     */
    public $broadcast_location;

    /**
     * @var string
     */
    public $closed_caption_type;

    /**
     * @var string
     */
    public $connection_code;

    /**
     * @var string
     */
    public $connection_code_expires_at;

    /**
     * @var string
     */
    public $created_at;

    /**
     * @var string
     */
    public $delivery_method;

    /**
     * @var string[]
     */
    public $delivery_protocols = [];

    /**
     * @var string
     */
    public $delivery_type;

    /**
     * @var string[][]
     */
    public $direct_playback_urls = [];

    /**
     * @var string
     */
    public $encoder;

    /**
     * @var bool
     */
    public $hosted_page;

    /**
     * @var string
     */
    public $hosted_page_description;

    /**
     * @var string
     */
    public $hosted_page_logo_image;

    /**
     * @var bool
     */
    public $hosted_page_sharing_icons;

    /**
     * @var string
     */
    public $hosted_page_title;

    /**
     * @var string
     */
    public $hosted_page_url;

    /**
     * @var string
     */
    public $id;

    /**
     * @var bool
     */
    public $low_latency;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $player_countdown;

    /**
     * @var string
     */
    public $player_countdown_at;

    /**
     * @var string
     */
    public $player_embed_code;

    /**
     * @var string
     */
    public $player_hls_playback_url;

    /**
     * @var string
     */
    public $player_id;

    /**
     * @var string
     */
    public $player_logo_image_url;

    /**
     * @var string
     */
    public $player_logo_position;

    /**
     * @var bool
     */
    public $player_responsive;

    /**
     * @var string
     */
    public $player_type;

    /**
     * @var string
     */
    public $player_video_poster_image_url;

    /**
     * @var int
     */
    public $player_width;

    /**
     * @var bool
     */
    public $recording;

    /**
     * @var
     */
    public $source_connection_information;

    /**
     * @var string
     */
    public $stream_source_id;

    /**
     * @var string[][]
     */
    public $stream_targets = [];

    /**
     * @var string
     */
    public $target_delivery_protocol;

    /**
     * @var string
     */
    public $transcoder_type;

    /**
     * @var string
     */
    public $updated_at;

    /**
     * @var bool
     */
    public $use_stream_source;

    /**
     * @var
     */
    public $ip_address;

    /**
     * @var string
     */
    public $state;
}
