<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\WowzaCdnStreamTarget;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<WowzaCdnStreamTarget>
 */
class WowzaCdnStreamTargetEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'stream_targets_wowza_cdn';
    protected const string RESOURCE_KEY = 'stream_target_wowza_cdn';

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(array $data = [], array $parameters = []): WowzaCdnStreamTarget
    {
        return $this->callForResource(WowzaApiClient::HTTP_POST, ['stream_targets', 'wowza_cdn'], $parameters, $data);
    }

    protected function createResource(stdClass $data): WowzaCdnStreamTarget
    {
        return new WowzaCdnStreamTarget($data);
    }

    /**
     * @param bool $force also when it is connected to a transcoder
     */
    public function delete(string $id, bool $force = false): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['stream_targets', 'wowza_cdn', $id], $force ? ['force' => true] : []);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $id, array $parameters = []): WowzaCdnStreamTarget
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['stream_targets', 'wowza_cdn', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<WowzaCdnStreamTarget>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['stream_targets', 'wowza_cdn'], $page, $perPage, $parameters);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(string $id, array $data = [], array $parameters = []): WowzaCdnStreamTarget
    {
        return $this->callForResource(
            WowzaApiClient::HTTP_PATCH,
            ['stream_targets', 'wowza_cdn', $id],
            $parameters,
            $data
        );
    }
}
