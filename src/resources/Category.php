<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class Category extends BaseResource
{
    public ?string $description = null;
    public ?string $id = null;
    public ?string $name = null;
    public ?string $parent_id = null;
}
