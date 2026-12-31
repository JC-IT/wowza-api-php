<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\OutputStreamTarget;
use JCIT\wowza\resources\StreamTarget;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<OutputStreamTarget>
 */
class OutputStreamTargetEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'output_stream_targets';
    protected const string RESOURCE_KEY = 'output_stream_target';

    private function changeState(
        string $transcoderId,
        string $outputId,
        string $streamTargetId,
        string $action
    ): StreamTarget {
        return new StreamTarget($this->callForData(
            WowzaApiClient::HTTP_PUT,
            ['transcoders', $transcoderId, 'outputs', $outputId, 'output_stream_targets', $streamTargetId, $action],
            key: 'stream_target'
        ));
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(
        string $transcoderId,
        string $outputId,
        array $data = [],
        array $parameters = []
    ): OutputStreamTarget {
        return $this->callForResource(
            WowzaApiClient::HTTP_POST,
            ['transcoders', $transcoderId, 'outputs', $outputId, 'output_stream_targets'],
            $parameters,
            $data
        );
    }

    protected function createResource(stdClass $data): OutputStreamTarget
    {
        return new OutputStreamTarget($data);
    }

    public function delete(string $transcoderId, string $outputId, string $streamTargetId): void
    {
        $this->call(
            WowzaApiClient::HTTP_DELETE,
            ['transcoders', $transcoderId, 'outputs', $outputId, 'output_stream_targets', $streamTargetId]
        );
    }

    /**
     * @return StreamTarget only contains the state
     */
    public function disable(string $transcoderId, string $outputId, string $streamTargetId): StreamTarget
    {
        return $this->changeState($transcoderId, $outputId, $streamTargetId, 'disable');
    }

    /**
     * @return StreamTarget only contains the state
     */
    public function enable(string $transcoderId, string $outputId, string $streamTargetId): StreamTarget
    {
        return $this->changeState($transcoderId, $outputId, $streamTargetId, 'enable');
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(
        string $transcoderId,
        string $outputId,
        string $streamTargetId,
        array $parameters = []
    ): OutputStreamTarget {
        return $this->callForResource(
            WowzaApiClient::HTTP_GET,
            ['transcoders', $transcoderId, 'outputs', $outputId, 'output_stream_targets', $streamTargetId],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<OutputStreamTarget>
     */
    public function list(
        string $transcoderId,
        string $outputId,
        int $page = 1,
        ?int $perPage = null,
        array $parameters = []
    ): Collection {
        return $this->callForCollection(
            ['transcoders', $transcoderId, 'outputs', $outputId, 'output_stream_targets'],
            $page,
            $perPage,
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(
        string $transcoderId,
        string $outputId,
        string $streamTargetId,
        array $data = [],
        array $parameters = []
    ): OutputStreamTarget {
        return $this->callForResource(
            WowzaApiClient::HTTP_PATCH,
            ['transcoders', $transcoderId, 'outputs', $outputId, 'output_stream_targets', $streamTargetId],
            $parameters,
            $data
        );
    }

    /**
     * @return StreamTarget only contains the state
     */
    public function restart(string $transcoderId, string $outputId, string $streamTargetId): StreamTarget
    {
        return $this->changeState($transcoderId, $outputId, $streamTargetId, 'restart');
    }
}
