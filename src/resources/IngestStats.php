<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class IngestStats extends BaseResource
{
    public ?stdClass $audio_codec = null;
    public ?stdClass $bits_in_rate = null;
    public ?stdClass $bytes_in_rate = null;
    public ?stdClass $connected = null;
    public ?stdClass $frame_rate = null;
    public ?stdClass $frame_size = null;
    public ?stdClass $height = null;
    public ?string $id = null;
    public ?stdClass $keyframe_interval = null;
    /** @var array<mixed>|stdClass|null */
    public array|stdClass|null $stream_target_status = null;
    /** @var array<mixed>|stdClass|null */
    public array|stdClass|null $trend = null;
    public ?stdClass $video_codec = null;
    public ?stdClass $width = null;
}
