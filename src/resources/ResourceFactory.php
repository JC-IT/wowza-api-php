<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use JCIT\wowza\WowzaApiClient;

class ResourceFactory
{
    public static function createFromApiResult($apiResult, BaseResource $resource): BaseResource
    {
//        var_dump($apiResult);die();
        foreach ($apiResult as $property => $value) {
            $resource->{$property} = $value;
        }

        return $resource;
    }

    public static function createBaseResourceCollection(
        WowzaApiClient $client,
        string $resourceClass,
        array $data,
        array $_links = null,
        string $resourceCollectionClass = null
    ): BaseCollection {
        $resourceCollectionClass = $resourceCollectionClass ?: $resourceClass . 'Collection';
        $data = $data ?: [];

        $result = new $resourceCollectionClass(count($data), $_links);
        foreach ($data as $item) {
            $result[] = static::createFromApiResult($item, new $resourceClass($client));
        }

        return $result;
    }

    public static function createCursorResourceCollection(
        WowzaApiClient $client,
        array $input,
        string $resourceClass,
        array $_links = null,
        string $resourceCollectionClass = null
    ): CursorCollection {
        if (null === $resourceCollectionClass) {
            $resourceCollectionClass = $resourceClass.'Collection';
        }

        $data = new $resourceCollectionClass($client, count($input), $_links);
        foreach ($input as $item) {
            $data[] = static::createFromApiResult($item, new $resourceClass($client));
        }

        return $data;
    }
}
