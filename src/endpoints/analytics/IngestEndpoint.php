<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints\analytics;

use JCIT\wowza\endpoints\AnalyticsEndpoint;
use JCIT\wowza\resources\IngestStats;
use JCIT\wowza\resources\ResourceFactory;

class IngestEndpoint extends AnalyticsEndpoint
{
    protected string $subResourcePath = 'ingest';

    public function liveStream(string $id, array $parameters = []): IngestStats
    {
        $resource = "{$this->getResourcePath()}/live_streams/" . urlencode($id) . $this->buildQueryString($parameters);

        $result = $this->client->performHttpCall(self::REST_GET, $resource);
        $result = $result->live_stream;

        return ResourceFactory::createFromApiResult($result, new IngestStats($this->client));
    }
}
