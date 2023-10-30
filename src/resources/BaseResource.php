<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use JCIT\wowza\WowzaApiClient;

abstract class BaseResource
{
    public function __construct(
        protected WowzaApiClient $client
    ) {
    }

    public function getClient(): WowzaApiClient
    {
        return $this->client;
    }
}
