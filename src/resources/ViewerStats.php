<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class ViewerStats extends BaseResource
{
    public string $id;
    public int $viewers;
    public array $countries;
    public array $renditions;
    public array $devices;
    public string $time_zone;
    public array $trend;
}
