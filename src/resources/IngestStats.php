<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class IngestStats extends BaseResource
{
    public string $id;
    public ?stdClass $audio_codec = null;
    public ?stdClass $bits_in_rate = null;
    public stdClass $bytes_in_rate;
    public stdClass $connected;
    public stdClass $frame_size;
    public ?stdClass $frame_rate = null;
    public stdClass $height;
    public stdClass $keyframe_interval;
    public stdClass $video_codec;
    public stdClass $width;
    public array $stream_target_status;
    public array $trend;
}
