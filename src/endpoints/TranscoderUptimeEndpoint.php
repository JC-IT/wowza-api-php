<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\TranscoderUptime;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<TranscoderUptime>
 */
class TranscoderUptimeEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'uptimes';
    protected const string RESOURCE_KEY = 'uptime';

    protected function createResource(stdClass $data): TranscoderUptime
    {
        return new TranscoderUptime($data);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $transcoderId, string $id, array $parameters = []): TranscoderUptime
    {
        return $this->callForResource(
            WowzaApiClient::HTTP_GET,
            ['transcoders', $transcoderId, 'uptimes', $id],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<TranscoderUptime>
     */
    public function list(string $transcoderId, int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['transcoders', $transcoderId, 'uptimes'], $page, $perPage, $parameters);
    }
}
