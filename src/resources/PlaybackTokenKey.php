<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class PlaybackTokenKey extends BaseResource
{
    public string $created_at;
    public string $id;
    public string $name;
    public string $organization_id;
    public string $value;
}
