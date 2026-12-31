<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class Video extends BaseResource
{
    /** @var list<stdClass>|null */
    public ?array $ad_insertion_points = null;
    public ?string $ad_keywords = null;
    /** @var list<stdClass>|null */
    public ?array $animated_previews = null;
    public ?bool $audio_only = null;
    public ?string $category_id = null;
    public ?string $created_at = null;
    public ?bool $deactivated = null;
    public ?string $description = null;
    /** @var array<mixed>|stdClass|null */
    public array|stdClass|null $drm = null;
    public ?int $duration_in_ms = null;
    public ?float $encoding_progress = null;
    /** @var list<stdClass>|null */
    public ?array $encodings = null;
    public ?string $error_message = null;
    public ?string $id = null;
    /** @var list<stdClass>|null */
    public ?array $images = null;
    public ?bool $multiple_audio_tracks = null;
    public ?string $name = null;
    public ?bool $no_ads = null;
    /** The id and type of the stream the video is made from */
    public ?stdClass $origin = null;
    public ?string $playback_token_behavior = null;
    public ?bool $published = null;
    public ?string $published_at = null;
    public ?bool $remote = null;
    public ?bool $shallow_copy = null;
    public ?string $shallow_copy_source_id = null;
    public ?string $state = null;
    /** @var list<string>|null */
    public ?array $tags = null;
    /** @var array<mixed>|stdClass|null */
    public array|stdClass|null $thumbnails = null;
    public ?bool $unpublish = null;
    public ?string $unpublished_at = null;
    public ?string $updated_at = null;
    public ?float $upload_progress = null;
    public ?string $upload_url = null;
    public ?int $version = null;
}
