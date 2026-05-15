<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class LiveStream extends BaseResource
{
    public int $aspect_ratio_height;
    public int $aspect_ratio_width;
    public string $id;
    public string $billing_mode;
    public string $broadcast_location;
    public string $closed_caption_type;
    public bool $countdown;
    public string $created_at;
    public string $delivery_method;
    /** @var list<string> */
    public array $delivery_protocols;
    public string $description;
    public stdClass $direct_playback_urls;
    public string $embed_code;
    public string $encoder;
    public bool $flowplayer;
    public string $hls_playback_url;
    public string $ip_address;
    public stdClass $hosted_page;
    public bool $low_latency;
    public string $name;
    public string $playback_stream_name;
    public string $player_id;
    public string $player_type;
    public bool $recording;
    public bool $save_asset;
    public stdClass $security;
    public stdClass $source_connection_information;
    public string $state;
    /** @var list<stdClass> */
    public array $stream_targets;
    public string $target_delivery_protocol;
    public string $transcoder_type;
    public string $updated_at;
    public bool $use_stream_source;
    public bool $vod_stream;
    public bool $watermark;
    public int $watermark_opacity;
    public string $watermark_position;
}
