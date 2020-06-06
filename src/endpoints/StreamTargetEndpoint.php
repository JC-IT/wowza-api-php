<?php

namespace JCIT\wowza\endpoints;

use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\resources\LiveStream;
use JCIT\wowza\resources\LiveStreamCollection;
use JCIT\wowza\resources\ResourceFactory;
use JCIT\wowza\resources\StreamTarget;
use JCIT\wowza\resources\StreamTargetCollection;

/**
 * Class LiveStreamEndpoint
 * @package JCIT\wowza\endpoints
 */
abstract class StreamTargetEndpoint extends CollectionEndpointAbstract
{
    protected $resourcePath = 'stream_targets';
    protected $resourcePathPluralize = false;

    /**
     * @param array $data
     * @param array $filters
     * @return LiveStream
     * @throws ApiException
     */
    public function create(array $data = [], array $filters = []): StreamTarget
    {
        return $this->rest_create([$this->getResultResourcePath(false) => $data], $filters);
    }

    /**
     * @param string $id
     * @param array $parameters
     * @return LiveStream
     * @throws ApiException
     */
    public function get(string $id, array $parameters = []): StreamTarget
    {
        return $this->rest_read($id, $parameters);
    }

    /**
     * @return StreamTarget
     */
    protected function getResourceObject(): StreamTarget
    {
        return new StreamTarget($this->client);
    }

    /**
     * @param \stdClass $_pagination
     * @param array $filters
     * @return StreamTargetCollection
     */
    protected function getResourceCollectionObject($_pagination, $filters = []): StreamTargetCollection
    {
        return new StreamTargetCollection($_pagination, $this, $filters);
    }

    /**
     * @param string $id
     * @param array $data
     * @return LiveStream
     * @throws ApiException
     */
    public function delete(string $id, array $data = []): StreamTarget
    {
        return $this->rest_delete($id, $data);
    }

    /**
     * @param null $pluralize
     * @return string
     */
    public function getResultResourcePath($pluralize = null)
    {
        $path = parent::getResultResourcePath(false);

        if ($pluralize === false) {
            $explodedPath = explode('/', $path);
            $explodedPath[0] = rtrim($explodedPath[0], 's');
            $path = implode('/', $explodedPath);
        }

        return str_replace('/', '_', $path);
    }

    /**
     * @param int $page
     * @param int $perPage
     * @param array $parameters
     * @return LiveStreamCollection
     * @throws ApiException
     */
    public function list(int $page = 1, int $perPage = null, array $parameters = []): StreamTargetCollection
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
    public function patch(string $id, array $data = [], array $filters = []): StreamTarget
    {
        return $this->rest_patch($id, [$this->getResultResourcePath(false) => $data], $filters);
    }

    /**
     * @param string $id
     * @return LiveStream
     * @throws ApiException
     */
    public function regenerateConnectionCode(string $id): StreamTarget
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/regenerate_connection_code";

        $result = $this->client->performHttpCall(self::REST_PUT, $resource);

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    /**
     * @param string $id
     * @return StreamTarget
     * @throws ApiException
     */
    public function currentMetrics(string $id): StreamTarget
    {
        $baseResourcePath = explode('/', $this->getResourcePath())[0];

        $resource = "{$baseResourcePath}/" . urlencode($id) . "/metrics/current";

        $result = $this->client->performHttpCall(self::REST_GET, $resource);

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    /**
     * @param string $id
     * @return StreamTarget
     * @throws ApiException
     */
    public function historicMetrics(string $id): StreamTarget
    {
        $baseResourcePath = explode('/', $this->getResourcePath())[0];

        $resource = "{$baseResourcePath}/" . urlencode($id) . "/metrics/historic";

        $result = $this->client->performHttpCall(self::REST_GET, $resource);

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }
}