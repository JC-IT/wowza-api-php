<?php

namespace JCIT\wowza\resources;

use JCIT\wowza\WowzaApiClient;

/**
 * Class BaseResource
 * @package JCIT\wowza\resources
 */
abstract class BaseResource
{
    /**
     * @var WowzaApiClient
     */
    protected $client;

    /**
     * @param $client
     */
    public function __construct(WowzaApiClient $client)
    {
        $this->client = $client;
    }
}