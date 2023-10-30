<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use GuzzleHttp\Utils;
use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\WowzaApiClient;
use JCIT\wowza\resources\BaseCollection;
use JCIT\wowza\resources\BaseResource;
use JCIT\wowza\resources\ResourceFactory;

abstract class EndpointAbstract
{
    const REST_CREATE = WowzaApiClient::HTTP_POST;
    const REST_READ = WowzaApiClient::HTTP_GET;
    const REST_GET = WowzaApiClient::HTTP_GET;
    const REST_LIST = WowzaApiClient::HTTP_GET;
    const REST_PATCH = WowzaApiClient::HTTP_PATCH;
    const REST_PUT = WowzaApiClient::HTTP_PUT;
    const REST_DELETE = WowzaApiClient::HTTP_DELETE;

    protected string $resourcePath;
    protected bool $resourcePathPluralize = true;
    protected string|null $parentId;

    public function __construct(
        protected WowzaApiClient $client
    ) {
    }

    protected function buildQueryString(array $filters): string
    {
        if (empty($filters)) {
            return "";
        }

        foreach ($filters as $key => $value) {
            if ($value === true) {
                $filters[$key] = "true";
            }

            if ($value === false) {
                $filters[$key] = "false";
            }
        }

        return "?" . http_build_query($filters, "", "&");
    }

    protected function rest_create(array $body, array $filters): BaseResource
    {
        $result = $this->client->performHttpCall(
            self::REST_CREATE,
            $this->getResourcePath() . $this->buildQueryString($filters),
            $this->parseRequestBody($body)
        );

        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    protected function rest_patch($id, array $body, array $filters): BaseResource
    {
        $result = $this->client->performHttpCall(
            self::REST_PATCH,
            "{$this->getResourcePath()}/{$id}" . $this->buildQueryString($filters),
            $this->parseRequestBody($body)
        );

        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    protected function rest_put($id, array $body, array $filters): BaseResource
    {
        $result = $this->client->performHttpCall(
            self::REST_PUT,
            "{$this->getResourcePath()}/{$id}" . $this->buildQueryString($filters),
            $this->parseRequestBody($body)
        );

        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    protected function rest_read($id, array $filters): BaseResource
    {
        if (empty($id)) {
            throw new ApiException("Invalid resource id.");
        }

        $id = urlencode($id);
        $result = $this->client->performHttpCall(
            self::REST_READ,
            "{$this->getResourcePath()}/{$id}" . $this->buildQueryString($filters)
        );

        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    protected function rest_delete($id, array $body = []): ?BaseResource
    {
        if (empty($id)) {
            throw new ApiException("Invalid resource id.");
        }

        $id = urlencode($id);
        $result = $this->client->performHttpCall(
            self::REST_DELETE,
            "{$this->getResourcePath()}/{$id}",
            $this->parseRequestBody($body)
        );

        if ($result === null) {
            return null;
        }

        $result = $result->{$this->getResultResourcePath(false)};

        return ResourceFactory::createFromApiResult($result, $this->getResourceObject());
    }

    protected function rest_list($page = 1, $perPage = null, array $filters = []): BaseCollection
    {
        $filters = array_merge(["page" => $page, "per_page" => $perPage], $filters);

        $apiPath = $this->getResourcePath() . $this->buildQueryString($filters);

        $result = $this->client->performHttpCall(self::REST_LIST, $apiPath);

        /** @var BaseCollection $collection */
        $collection = $this->getResourceCollectionObject($result->pagination ?? null);

        foreach ($result->{$this->getResultResourcePath()} as $dataResult) {
            $collection[] = ResourceFactory::createFromApiResult($dataResult, $this->getResourceObject());
        }

        return $collection;
    }

    abstract protected function getResourceObject(): BaseResource;

    public function setResourcePath(string $resourcePath): self
    {
        $this->resourcePath = strtolower($resourcePath);
        return $this;
    }

    public function getResourcePath($pluralize = null): string
    {
//        if (strpos($this->resourcePath, "_") !== false) {
//            list($parentResource, $childResource) = explode("_", $this->resourcePath, 2);
//
//            if (empty($this->parentId)) {
//                throw new ApiException("Subresource '{$this->resourcePath}' used without parent '$parentResource' ID.");
//            }
//
//            return "$parentResource/{$this->parentId}/$childResource";
//        }

        return $this->resourcePath . (($pluralize ?? $this->resourcePathPluralize) ? 's' : '');
    }

    public function getResultResourcePath($pluralize = null): string
    {
        return $this->getResourcePath($pluralize);
    }

    protected function parseRequestBody(array $body): string|null
    {
        if (empty($body)) {
            return null;
        }

        try {
            $encoded = Utils::jsonEncode($body);
        } catch (\InvalidArgumentException $e) {
            throw new ApiException("Error encoding parameters into JSON: '".$e->getMessage()."'.");
        }

        return $encoded;
    }
}
