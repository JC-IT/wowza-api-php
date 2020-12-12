<?php

namespace JCIT\wowza\endpoints;

use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\resources\LiveStream;
use JCIT\wowza\resources\LiveStreamCollection;
use JCIT\wowza\resources\LiveStreamStats;
use JCIT\wowza\resources\ResourceFactory;

/**
 * Class LiveStreamEndpoint
 * @package JCIT\wowza\endpoints
 */
class LiveStreamEndpoint extends CollectionEndpointAbstract
{
    protected $resourcePath = 'live_stream';

    /**
     * @param array $data
     * @param array $filters
     * @return LiveStream
     * @throws ApiException
     */
    public function create(array $data = [], array $filters = []): LiveStream
    {
        return $this->rest_create(['live_stream' => $data], $filters);
    }

    /**
     * @param string $id
     * @param array $parameters
     * @return LiveStream
     * @throws ApiException
     */
    public function get(string $id, array $parameters = []): LiveStream
    {
        return $this->rest_read($id, $parameters);
    }

    /**
     * @param string $id
     * @param array $data
     * @return LiveStream
     * @throws ApiException
     */
    public function delete(string $id, array $data = []): LiveStream
    {
        return $this->rest_delete($id, $data);
    }

    /**
     * @return LiveStream
     */
    protected function getResourceObject()
    {
        return new LiveStream($this->client);
    }

    /**
     * @param \stdClass $_pagination
     * @param array $filters
     * @return LiveStreamCollection
     */
    protected function getResourceCollectionObject($_pagination, $filters = []): LiveStreamCollection
    {
        return new LiveStreamCollection($_pagination, $this, $filters);
    }

    /**
     * @param int $page
     * @param int $perPage
     * @param array $parameters
     * @return LiveStreamCollection
     * @throws ApiException
     */
    public function list(int $page = 1, int $perPage = null, array $parameters = []): LiveStreamCollection
    {
        return $this->rest_list($page, $perPage, $parameters);
    }

    /**
     * @param string $id
     * @param array $data
     * @param array $filters
     * @return LiveStream
     * @throws ApiException
     */
    public function patch(string $id, array $data = [], array $filters = []): LiveStream
    {
        return $this->rest_patch($id, ['live_stream' => $data], $filters);
    }

    /**
     * @param string $id
     * @return LiveStream
     * @throws ApiException
     */
    public function regenerateConnectionCode(string $id): LiveStream
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/regenerate_connection_code";

        $result = $this->client->performHttpCall(self::REST_PUT, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStream($this->client));
    }

    /**
     * @param string $id
     * @return LiveStream
     * @throws ApiException
     */
    public function reset(string $id): LiveStream
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/reset";

        $result = $this->client->performHttpCall(self::REST_PUT, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStream($this->client));
    }

    /**
     * @param string $id
     * @return LiveStream
     * @throws ApiException
     */
    public function start(string $id): LiveStream
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/start";

        $result = $this->client->performHttpCall(self::REST_PUT, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStream($this->client));
    }

    /**
     * @param string $id
     * @return LiveStream
     * @throws ApiException
     */
    public function state(string $id): LiveStream
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/state";

        $result = $this->client->performHttpCall(self::REST_GET, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStream($this->client));
    }

    /**
     * @param string $id
     * @return LiveStream
     * @throws ApiException
     */
    public function stats(string $id): LiveStreamStats
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/stats";

        $result = $this->client->performHttpCall(self::REST_GET, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStreamStats($this->client));
    }

    /**
     * @param string $id
     * @return LiveStream
     * @throws ApiException
     */
    public function stop(string $id): LiveStream
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/stop";

        $result = $this->client->performHttpCall(self::REST_PUT, $resource);
        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, new LiveStream($this->client));
    }
}