<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Category;
use JCIT\wowza\resources\Collection;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<Category>
 */
class CategoryEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'categories';
    protected const string RESOURCE_KEY = 'category';

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(array $data = [], array $parameters = []): Category
    {
        return $this->callForResource(WowzaApiClient::HTTP_POST, ['categories'], $parameters, $data);
    }

    protected function createResource(stdClass $data): Category
    {
        return new Category($data);
    }

    public function delete(string $id): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['categories', $id]);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $id, array $parameters = []): Category
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['categories', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<Category>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['categories'], $page, $perPage, $parameters);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(string $id, array $data = [], array $parameters = []): Category
    {
        return $this->callForResource(WowzaApiClient::HTTP_PATCH, ['categories', $id], $parameters, $data);
    }
}
