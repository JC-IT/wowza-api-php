<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class PlaybackTokenKey extends BaseResource
{
    public ?string $created_at = null;
    public ?string $id = null;
    public ?string $name = null;
    public ?string $organization_id = null;
    public ?string $value = null;
}
