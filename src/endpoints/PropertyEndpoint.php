<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\Property;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * Properties of a transcoder or stream target
 *
 * @extends ResourceEndpointAbstract<Property>
 */
class PropertyEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'properties';
    protected const string RESOURCE_KEY = 'property';

    public function __construct(
        WowzaApiClient $client,
        private readonly string $parentPath
    ) {
        parent::__construct($client);
    }

    public function create(string $parentId, string $section, string $key, mixed $value): Property
    {
        return $this->callForResource(
            WowzaApiClient::HTTP_POST,
            [$this->parentPath, $parentId, 'properties'],
            data: ['section' => $section, 'key' => $key, 'value' => $value]
        );
    }

    protected function createResource(stdClass $data): Property
    {
        return new Property($data);
    }

    public function delete(string $parentId, string $id): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, [$this->parentPath, $parentId, 'properties', $id]);
    }

    public function get(string $parentId, string $id): Property
    {
        return $this->callForResource(
            WowzaApiClient::HTTP_GET,
            [$this->parentPath, $parentId, 'properties', $id]
        );
    }

    /**
     * @return Collection<Property>
     */
    public function list(string $parentId): Collection
    {
        return $this->callForCollection([$this->parentPath, $parentId, 'properties']);
    }
}
