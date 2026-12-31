<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class StreamTarget extends BaseResource
{
    public ?string $connection_code = null;
    public ?string $created_at = null;
    public ?string $id = null;
    public ?string $name = null;
    public ?string $state = null;
    public ?string $type = null;
    public ?string $updated_at = null;
}
