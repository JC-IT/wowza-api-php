<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints\analytics;

use JCIT\wowza\endpoints\EndpointAbstract;
use JCIT\wowza\resources\IngestStats;
use JCIT\wowza\WowzaApiClient;

class IngestEndpoint extends EndpointAbstract
{
    /**
     * @param array<string, mixed> $parameters
     */
    public function liveStream(string $id, array $parameters = []): IngestStats
    {
        return new IngestStats(
            $this->callForData(
                WowzaApiClient::HTTP_GET,
                ['analytics', 'ingest', 'live_streams', $id],
                $parameters,
                key: 'live_stream'
            )
        );
    }
}
