<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\resources\LiveStream;
use JCIT\wowza\resources\LiveStreamCollection;
use JCIT\wowza\resources\ResourceFactory;
use JCIT\wowza\resources\StreamTarget;
use JCIT\wowza\resources\StreamTargetCollection;

abstract class StreamTargetEndpoint extends CollectionEndpointAbstract
{
    protected string $resourcePath = 'stream_targets';
    protected bool $resourcePathPluralize = false;

    public function create(array $data = [], array $filters = []): StreamTarget
    {
        return $this->rest_create([$this->getResultResourcePath(false) => $data], $filters);
    }

    public function get(string $id, array $parameters = []): StreamTarget
    {
        return $this->rest_read($id, $parameters);
    }

    protected function getResourceObject(): StreamTarget
    {
        return new StreamTarget($this->client);
    }

    protected function getResourceCollectionObject($_pagination, array $filters = []): StreamTargetCollection
    {
        return new StreamTargetCollection($_pagination, $this, $filters);
    }

    public function delete(string $id, array $data = []): StreamTarget
    {
        return $this->rest_delete($id, $data);
    }

    public function getResultResourcePath($pluralize = null): string
    {
        $path = parent::getResultResourcePath(false);

        if ($pluralize === false) {
            $explodedPath = explode('/', $path);
            $explodedPath[0] = rtrim($explodedPath[0], 's');
            $path = implode('/', $explodedPath);
        }

        return str_replace('/', '_', $path);
    }

    public function list(int $page = 1, int $perPage = null, array $parameters = []): StreamTargetCollection
    {
        return $this->rest_list($page, $perPage, $parameters);
    }

    public function patch(string $id, array $data = [], array $filters = []): StreamTarget
    {
        return $this->rest_patch($id, [$this->getResultResourcePath(false) => $data], $filters);
    }

    public function regenerateConnectionCode(string $id): StreamTarget
    {
        $resource = "{$this->getResourcePath()}/" . urlencode($id) . "/regenerate_connection_code";

        $result = $this->client->performHttpCall(self::REST_PUT, $resource);

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    public function currentMetrics(string $id): StreamTarget
    {
        $baseResourcePath = explode('/', $this->getResourcePath())[0];

        $resource = "{$baseResourcePath}/" . urlencode($id) . "/metrics/current";

        $result = $this->client->performHttpCall(self::REST_GET, $resource);

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    public function historicMetrics(string $id): StreamTarget
    {
        $baseResourcePath = explode('/', $this->getResourcePath())[0];

        $resource = "{$baseResourcePath}/" . urlencode($id) . "/metrics/historic";

        $result = $this->client->performHttpCall(self::REST_GET, $resource);

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }
}
