<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\StreamSource;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<StreamSource>
 */
class StreamSourceEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'stream_sources';
    protected const string RESOURCE_KEY = 'stream_source';

    protected function createResource(stdClass $data): StreamSource
    {
        return new StreamSource($data);
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<StreamSource>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['stream_sources'], $page, $perPage, $parameters);
    }
}
