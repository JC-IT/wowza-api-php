<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class LiveStream extends BaseResource
{
    public ?int $aspect_ratio_height = null;
    public ?int $aspect_ratio_width = null;
    public ?string $asset_id = null;
    public ?string $billing_mode = null;
    public ?string $broadcast_location = null;
    public ?string $closed_caption_type = null;
    public ?string $connection_code = null;
    public ?string $connection_code_expires_at = null;
    public ?bool $countdown = null;
    public ?string $countdown_at = null;
    public ?string $countdown_timezone = null;
    public ?string $created_at = null;
    public ?string $delivery_method = null;
    /** @var list<string>|null */
    public ?array $delivery_protocols = null;
    public ?string $description = null;
    public ?stdClass $direct_playback_urls = null;
    public ?string $embed_code = null;
    public ?string $encoder = null;
    public ?bool $flowplayer = null;
    public ?string $hls_playback_url = null;
    public ?stdClass $hosted_page = null;
    public ?string $id = null;
    public ?string $ip_address = null;
    public ?string $logo_image_url = null;
    public ?string $logo_position = null;
    public ?bool $low_latency = null;
    public ?string $name = null;
    public ?string $playback_stream_name = null;
    /** @deprecated by Wowza, use the separate properties, such as hls_playback_url */
    public ?stdClass $player = null;
    public ?string $player_id = null;
    public ?string $player_type = null;
    public ?bool $recording = null;
    public ?string $reference_id = null;
    public ?bool $save_asset = null;
    public ?stdClass $security = null;
    public ?stdClass $source_connection_information = null;
    public ?string $state = null;
    public ?string $stream_source_id = null;
    /** @var list<stdClass>|null */
    public ?array $stream_targets = null;
    public ?string $target_delivery_protocol = null;
    public ?string $thumbnail_url = null;
    public ?string $transcoder_type = null;
    public ?string $updated_at = null;
    public ?bool $use_stream_source = null;
    public ?string $video_poster_image_url = null;
    public ?bool $vod_stream = null;
    public ?bool $watermark = null;
    public ?int $watermark_height = null;
    public ?string $watermark_image_url = null;
    public ?int $watermark_opacity = null;
    public ?string $watermark_position = null;
    public ?int $watermark_width = null;
    public ?int $width = null;
}
