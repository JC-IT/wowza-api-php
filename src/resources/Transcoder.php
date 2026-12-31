<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class Transcoder extends BaseResource
{
    public ?string $application_name = null;
    public ?string $asset_id = null;
    public ?string $billing_mode = null;
    public ?string $broadcast_location = null;
    public ?int $buffer_size = null;
    public ?string $closed_caption_type = null;
    public ?string $created_at = null;
    public ?string $delivery_method = null;
    /** @var list<string>|null */
    public ?array $delivery_protocols = null;
    public ?string $description = null;
    public ?stdClass $direct_playback_urls = null;
    public ?bool $disable_authentication = null;
    public ?string $domain_name = null;
    public ?string $id = null;
    public ?int $idle_timeout = null;
    public ?string $ip_address = null;
    public ?bool $low_latency = null;
    public ?string $name = null;
    /** @var list<stdClass>|null */
    public ?array $outputs = null;
    public ?string $password = null;
    public ?int $play_maximum_connections = null;
    public ?string $playback_stream_name = null;
    public ?string $protocol = null;
    public ?stdClass $recording = null;
    public ?string $reference_id = null;
    public ?int $source_port = null;
    public ?string $source_url = null;
    public ?string $state = null;
    public ?string $stream_extension = null;
    public ?string $stream_name = null;
    public ?string $stream_source_id = null;
    public ?stdClass $stream_targets = null;
    public ?bool $suppress_stream_target_start = null;
    public ?string $thumbnail_url = null;
    public ?string $transcoder_type = null;
    public ?string $updated_at = null;
    public ?string $uptime_id = null;
    public ?string $username = null;
    public ?bool $watermark = null;
    public ?int $watermark_height = null;
    public ?string $watermark_image_url = null;
    public ?int $watermark_opacity = null;
    public ?string $watermark_position = null;
    public ?int $watermark_width = null;
    public ?string $workflow = null;
}
