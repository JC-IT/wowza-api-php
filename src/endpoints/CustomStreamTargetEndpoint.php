<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\CustomStreamTarget;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<CustomStreamTarget>
 */
class CustomStreamTargetEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'stream_targets_custom';
    protected const string RESOURCE_KEY = 'stream_target_custom';

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(array $data = [], array $parameters = []): CustomStreamTarget
    {
        return $this->callForResource(WowzaApiClient::HTTP_POST, ['stream_targets', 'custom'], $parameters, $data);
    }

    protected function createResource(stdClass $data): CustomStreamTarget
    {
        return new CustomStreamTarget($data);
    }

    /**
     * @param bool $force also when it is connected to a transcoder
     */
    public function delete(string $id, bool $force = false): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['stream_targets', 'custom', $id], $force ? ['force' => true] : []);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $id, array $parameters = []): CustomStreamTarget
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['stream_targets', 'custom', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<CustomStreamTarget>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['stream_targets', 'custom'], $page, $perPage, $parameters);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(string $id, array $data = [], array $parameters = []): CustomStreamTarget
    {
        return $this->callForResource(
            WowzaApiClient::HTTP_PATCH,
            ['stream_targets', 'custom', $id],
            $parameters,
            $data
        );
    }
}
