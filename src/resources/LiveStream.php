<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class LiveStream extends BaseResource
{
    public int $aspect_ratio_height;
    public int $aspect_ratio_width;
    public int $asset_id;
    public string $billing_mode;
    public string $broadcast_location;
    public string $closed_caption_type;
    public string $connection_code;
    public string $connection_code_expires_at;
    public string $created_at;
    public string $delivery_method;
    /**
     * @var string[]
     */
    public array $delivery_protocols = [];
    public stdClass $direct_playback_urls;
    public string $encoder;
    public stdClass $hosted_page;
    public string $id;
    public string $ip_address;
    public bool $low_latency;
    public string $name;
    public string $playback_stream_name;
    public stdClass $player;
    public bool $recording;
    public string $reference_id;
    public bool $save_asset;
    public stdClass $source_connection_information;
    public string $state;
    public string $stream_source_id;
    /**
     * @var stdClass[]
     */
    public array $stream_targets;
    public string $target_delivery_protocol;
    public string $transcoder_type;
    public string $updated_at;
    public bool $use_stream_source;
    public bool $vod_stream;
}
