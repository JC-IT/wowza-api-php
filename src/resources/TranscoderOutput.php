<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class TranscoderOutput extends BaseResource
{
    public ?int $aspect_ratio_height = null;
    public ?int $aspect_ratio_width = null;
    public ?string $audio_codec = null;
    public ?int $bitrate_audio = null;
    public ?int $bitrate_video = null;
    public ?string $created_at = null;
    /** @var list<string>|null */
    public ?array $delete_restrictions = null;
    public ?string $framerate_reduction = null;
    public ?string $h264_profile = null;
    public ?string $id = null;
    public ?string $keyframes = null;
    public ?string $name = null;
    /** @var list<stdClass>|null */
    public ?array $output_stream_targets = null;
    public ?string $target_state = null;
    public ?string $transcoder_id = null;
    public ?string $type = null;
    public ?string $updated_at = null;
    public ?string $video_codec = null;
}
