<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class Video extends BaseResource
{
    public string $ad_keywords;
    /** @var list<stdClass> */
    public array $animated_previews;
    public bool $audio_only;
    public string $created_at;
    public string $id;
    public string $category_id;
    public bool $deactivated;
    public string $description;
    public int $duration_in_ms;
    public float $encoding_progress;
    /** @var list<stdClass> */
    public array $encodings;
    public string $error_message;
    /** @var list<stdClass> */
    public array $images;
    public bool $multiple_audio_tracks;
    public string $name;
    public bool $no_ads;
    public stdClass $origin;
    public string $playback_token_behaviour;
    public bool $published;
    public string $published_at;
    public bool $remote;
    public bool $shallow_copy;
    public string $state;
    public array $tags;
    public bool $unpublish;
    public string $unpublished_at;
    public string $updated_at;
    public float $upload_progress;
    public int $version;
}
