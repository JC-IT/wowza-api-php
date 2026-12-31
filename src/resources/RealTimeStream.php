<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class RealTimeStream extends BaseResource
{
    public ?string $created_at = null;
    public ?string $description = null;
    public ?bool $disable_vod_encoder = null;
    public ?string $embed_code = null;
    public ?bool $enable_player_and_hosted_page = null;
    public ?bool $enable_secure_viewer = null;
    public ?string $expires_on = null;
    public ?bool $flowplayer = null;
    public ?stdClass $hosted_page = null;
    public ?string $id = null;
    public ?string $logo_image_url = null;
    public ?string $logo_position = null;
    public ?string $name = null;
    /** @deprecated by Wowza, use the separate properties */
    public ?stdClass $player = null;
    public ?string $player_id = null;
    public ?string $player_type = null;
    public ?bool $recording = null;
    public ?string $reference_id = null;
    public ?string $region = null;
    public ?string $rtmp_url = null;
    public ?string $state = null;
    public ?string $stream_name = null;
    public ?string $subscribe_token = null;
    public ?string $token = null;
    public ?string $updated_at = null;
    public ?string $video_poster_image_url = null;
    public ?int $width = null;
}
