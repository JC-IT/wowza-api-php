<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints\analytics;

use JCIT\wowza\endpoints\EndpointAbstract;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * Returns the data as is, since every report has other fields
 */
class EngagementEndpoint extends EndpointAbstract
{
    /**
     * @param array<string, mixed> $parameters
     */
    public function vodStream(string $id, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'engagement', 'vod_streams', $id],
            $parameters,
            key: 'vod_stream'
        );
    }
}
