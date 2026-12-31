<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\TranscoderOutput;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<TranscoderOutput>
 */
class TranscoderOutputEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'outputs';
    protected const string RESOURCE_KEY = 'output';

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(string $transcoderId, array $data = [], array $parameters = []): TranscoderOutput
    {
        return $this->callForResource(
            WowzaApiClient::HTTP_POST,
            ['transcoders', $transcoderId, 'outputs'],
            $parameters,
            $data
        );
    }

    protected function createResource(stdClass $data): TranscoderOutput
    {
        return new TranscoderOutput($data);
    }

    public function delete(string $transcoderId, string $id): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['transcoders', $transcoderId, 'outputs', $id]);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $transcoderId, string $id, array $parameters = []): TranscoderOutput
    {
        return $this->callForResource(
            WowzaApiClient::HTTP_GET,
            ['transcoders', $transcoderId, 'outputs', $id],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<TranscoderOutput>
     */
    public function list(string $transcoderId, int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['transcoders', $transcoderId, 'outputs'], $page, $perPage, $parameters);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(string $transcoderId, string $id, array $data = [], array $parameters = []): TranscoderOutput
    {
        return $this->callForResource(
            WowzaApiClient::HTTP_PATCH,
            ['transcoders', $transcoderId, 'outputs', $id],
            $parameters,
            $data
        );
    }
}
