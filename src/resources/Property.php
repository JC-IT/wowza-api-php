<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class Property extends BaseResource
{
    public ?string $key = null;
    public ?string $section = null;
    public ?string $value = null;
}
