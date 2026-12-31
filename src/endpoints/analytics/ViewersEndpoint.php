<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints\analytics;

use JCIT\wowza\endpoints\EndpointAbstract;
use JCIT\wowza\resources\ViewerStats;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * Without the parameters from and to only the viewers of current streams are returned, the parameter include adds the
 * countries, renditions, devices and trend
 */
class ViewersEndpoint extends EndpointAbstract
{
    /**
     * @param array<string, mixed> $parameters
     */
    public function account(array $parameters = []): ViewerStats
    {
        return new ViewerStats(
            $this->callForData(
                WowzaApiClient::HTTP_GET,
                ['analytics', 'viewers', 'account'],
                $parameters,
                key: 'account'
            )
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function accountTotal(array $parameters = []): ViewerStats
    {
        return new ViewerStats(
            $this->callForData(
                WowzaApiClient::HTTP_GET,
                ['analytics', 'viewers', 'account', 'total'],
                $parameters,
                key: 'account'
            )
        );
    }

    /**
     * @param array<string, mixed> $parameters
     * @return list<ViewerStats>
     */
    private function callForList(string $type, array $parameters): array
    {
        $result = $this->callForData(WowzaApiClient::HTTP_GET, ['analytics', 'viewers', $type], $parameters);

        return array_map(
            static fn (stdClass $item): ViewerStats => new ViewerStats($item),
            array_values((array) ($result->{$type} ?? []))
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function liveStream(string $id, array $parameters = []): ViewerStats
    {
        return new ViewerStats(
            $this->callForData(
                WowzaApiClient::HTTP_GET,
                ['analytics', 'viewers', 'live_streams', $id],
                $parameters,
                key: 'live_stream'
            )
        );
    }

    /**
     * @param array<string, mixed> $parameters
     * @return list<ViewerStats> only contain the id and viewers
     */
    public function liveStreams(array $parameters = []): array
    {
        return $this->callForList('live_streams', $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function liveStreamTotal(string $id, array $parameters = []): ViewerStats
    {
        return new ViewerStats(
            $this->callForData(
                WowzaApiClient::HTTP_GET,
                ['analytics', 'viewers', 'live_streams', $id, 'total'],
                $parameters,
                key: 'live_stream'
            )
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function streamTarget(string $id, array $parameters = []): ViewerStats
    {
        return new ViewerStats(
            $this->callForData(
                WowzaApiClient::HTTP_GET,
                ['analytics', 'viewers', 'stream_targets', $id],
                $parameters,
                key: 'stream_target'
            )
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function streamTargetTotal(string $id, array $parameters = []): ViewerStats
    {
        return new ViewerStats(
            $this->callForData(
                WowzaApiClient::HTTP_GET,
                ['analytics', 'viewers', 'stream_targets', $id, 'total'],
                $parameters,
                key: 'stream_target'
            )
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function vodStream(string $id, array $parameters = []): ViewerStats
    {
        return new ViewerStats(
            $this->callForData(
                WowzaApiClient::HTTP_GET,
                ['analytics', 'viewers', 'vod_streams', $id],
                $parameters,
                key: 'vod_stream'
            )
        );
    }

    /**
     * @param array<string, mixed> $parameters
     * @return list<ViewerStats> only contain the id and viewers
     */
    public function vodStreams(array $parameters = []): array
    {
        return $this->callForList('vod_streams', $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function vodStreamTotal(string $id, array $parameters = []): ViewerStats
    {
        return new ViewerStats(
            $this->callForData(
                WowzaApiClient::HTTP_GET,
                ['analytics', 'viewers', 'vod_streams', $id, 'total'],
                $parameters,
                key: 'vod_stream'
            )
        );
    }
}
