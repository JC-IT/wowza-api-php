<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class ViewerStats extends BaseResource
{
    /** @var array<mixed>|stdClass|null */
    public array|stdClass|null $countries = null;
    /** @var array<mixed>|stdClass|null */
    public array|stdClass|null $devices = null;
    public ?string $id = null;
    public ?stdClass $limits = null;
    /** @var array<mixed>|stdClass|null */
    public array|stdClass|null $renditions = null;
    public ?string $time_zone = null;
    /** @var array<mixed>|stdClass|null */
    public array|stdClass|null $trend = null;
    public ?int $viewers = null;
}
