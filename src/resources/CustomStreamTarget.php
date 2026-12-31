<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class CustomStreamTarget extends StreamTarget
{
    public ?string $backup_url = null;
    /** @var list<string>|null */
    public ?array $delivery_protocols = null;
    public ?string $password = null;
    public ?stdClass $playback_urls = null;
    public ?string $primary_url = null;
    public ?string $provider = null;
    public ?string $stream_name = null;
    public ?string $username = null;
}
