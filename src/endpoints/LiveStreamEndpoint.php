<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\resources\LiveStream;
use JCIT\wowza\resources\LiveStreamCollection;
use JCIT\wowza\resources\LiveStreamStats;
use JCIT\wowza\resources\ResourceFactory;

class LiveStreamEndpoint extends CollectionEndpointAbstract
{
    protected string $resourcePath = 'live_stream';

    public function create(array $data = [], array $filters = []): LiveStream
    {
        return $this->rest_create(['live_stream' => $data], $filters);
    }

    public function get(string $id, array $parameters = []): LiveStream
    {
        return $this->rest_read($id, $parameters);
    }

    public function delete(string $id, array $data = []): LiveStream
    {
        return $this->rest_delete($id, $data);
    }

    protected function getResourceObject(): LiveStream
    {
        return new LiveStream($this->client);
    }

    protected function getResourceCollectionObject(\stdClass|null $_pagination, array $filters = []): LiveStreamCollection
    {
        return new LiveStreamCollection($_pagination, $this, $filters);
    }

    public function list(int $page = 1, int $perPage = null, array $parameters = []): LiveStreamCollection
    {
        return $this->rest_list($page, $perPage, $parameters);
    }

    public function patch(string $id, array $data = [], array $filters = []): LiveStream
    {
        return $this->rest_patch($id, ['live_stream' => $data], $filters);
    }

    public function regenerateConnectionCode(string $id): LiveStream
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/regenerate_connection_code";

        $result = $this->client->performHttpCall(self::REST_PUT, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStream($this->client));
    }

    public function reset(string $id): LiveStream
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/reset";

        $result = $this->client->performHttpCall(self::REST_PUT, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStream($this->client));
    }

    public function start(string $id): LiveStream
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/start";

        $result = $this->client->performHttpCall(self::REST_PUT, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStream($this->client));
    }

    public function state(string $id): LiveStream
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/state";

        $result = $this->client->performHttpCall(self::REST_GET, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStream($this->client));
    }

    public function stats(string $id): LiveStreamStats
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/stats";

        $result = $this->client->performHttpCall(self::REST_GET, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStreamStats($this->client));
    }

    public function stop(string $id): LiveStream
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/stop";

        $result = $this->client->performHttpCall(self::REST_PUT, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStream($this->client));
    }
}
