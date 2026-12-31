<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class WowzaStreamSource extends StreamSource
{
    public ?string $primary_url = null;
    public ?string $state = null;
    public ?string $stream_name = null;
    /** @var list<stdClass>|null */
    public ?array $transcoders = null;
}
