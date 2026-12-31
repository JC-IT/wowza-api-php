<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\resources\BaseResource;
use JCIT\wowza\resources\Collection;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @template T of BaseResource
 */
abstract class ResourceEndpointAbstract extends EndpointAbstract
{
    /** Name of a list of resources in the response */
    protected const string COLLECTION_KEY = '';
    /** Name of a resource in the request and response */
    protected const string RESOURCE_KEY = '';

    /**
     * @param list<string> $path
     * @param array<string, mixed> $parameters
     * @return Collection<T>
     */
    protected function callForCollection(
        array $path,
        int $page = 1,
        ?int $perPage = null,
        array $parameters = []
    ): Collection {
        $result = $this->callForData(
            WowzaApiClient::HTTP_GET,
            $path,
            ['page' => $page, 'per_page' => $perPage, ...$parameters]
        );
        $items = $result->{static::COLLECTION_KEY} ?? null;
        if (!is_array($items)) {
            throw new ApiException("The response does not contain '" . static::COLLECTION_KEY . "'.");
        }

        $pagination = $result->pagination ?? null;

        return new Collection(
            array_map(
                fn (stdClass $item): BaseResource => $this->createResource($this->unwrap($item, static::RESOURCE_KEY)),
                array_values($items)
            ),
            $pagination instanceof stdClass ? $pagination : null,
            fn (int $page): Collection => $this->callForCollection($path, $page, $perPage, $parameters)
        );
    }

    /**
     * @param list<string> $path
     * @param array<string, mixed> $parameters
     * @param array<string, mixed>|null $data
     * @return T
     */
    protected function callForResource(
        string $httpMethod,
        array $path,
        array $parameters = [],
        ?array $data = null
    ): BaseResource {
        return $this->createResource($this->callForData(
            $httpMethod,
            $path,
            $parameters,
            // An empty array would be encoded as a list
            $data === null ? null : [static::RESOURCE_KEY => (object) $data],
            static::RESOURCE_KEY
        ));
    }

    /**
     * @return T
     */
    abstract protected function createResource(stdClass $data): BaseResource;
}
