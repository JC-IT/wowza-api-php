<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\Schedule;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<Schedule>
 */
class ScheduleEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'schedules';
    protected const string RESOURCE_KEY = 'schedule';

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(array $data = [], array $parameters = []): Schedule
    {
        return $this->callForResource(WowzaApiClient::HTTP_POST, ['schedules'], $parameters, $data);
    }

    protected function createResource(stdClass $data): Schedule
    {
        return new Schedule($data);
    }

    public function delete(string $id): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['schedules', $id]);
    }

    public function disable(string $id): Schedule
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['schedules', $id, 'disable']);
    }

    public function enable(string $id): Schedule
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['schedules', $id, 'enable']);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $id, array $parameters = []): Schedule
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['schedules', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<Schedule>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['schedules'], $page, $perPage, $parameters);
    }

    /**
     * @return Collection<Schedule>
     */
    public function listByTranscoder(string $transcoderId): Collection
    {
        return $this->callForCollection(['transcoders', $transcoderId, 'schedules']);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(string $id, array $data = [], array $parameters = []): Schedule
    {
        return $this->callForResource(WowzaApiClient::HTTP_PATCH, ['schedules', $id], $parameters, $data);
    }

    public function state(string $id): Schedule
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['schedules', $id, 'state']);
    }
}
