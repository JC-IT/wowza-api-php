<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\WowzaApiClient;
use stdClass;

abstract class EndpointAbstract
{
    public function __construct(
        protected readonly WowzaApiClient $client
    ) {
    }

    /**
     * @param array<string, mixed> $parameters
     */
    private function buildQueryString(array $parameters): string
    {
        array_walk_recursive($parameters, static function (mixed &$value): void {
            $value = is_bool($value) ? ($value ? 'true' : 'false') : $value;
        });
        $query = http_build_query($parameters);

        return $query === '' ? '' : '?' . $query;
    }

    /**
     * @param list<string> $path parts of the path, ids are encoded
     * @param array<string, mixed> $parameters query parameters
     * @param array<string, mixed>|null $body
     */
    protected function call(string $httpMethod, array $path, array $parameters = [], ?array $body = null): ?stdClass
    {
        if (in_array('', $path, true)) {
            throw new ApiException('Invalid resource id.');
        }

        try {
            $encodedBody = $body === null ? null : json_encode($body, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new ApiException("Error encoding parameters into JSON: '{$e->getMessage()}'.", previous: $e);
        }

        // Some endpoints accept multiple ids, separated by commas
        $encodedPath = str_replace('%2C', ',', implode('/', array_map(rawurlencode(...), $path)));

        return $this->client->performHttpCall(
            $httpMethod,
            $encodedPath . $this->buildQueryString($parameters),
            $encodedBody
        );
    }

    /**
     * @param list<string> $path
     * @param array<string, mixed> $parameters
     * @param array<string, mixed>|null $body
     * @param string|null $key the response is usually wrapped in the name of the resource
     */
    protected function callForData(
        string $httpMethod,
        array $path,
        array $parameters = [],
        ?array $body = null,
        ?string $key = null
    ): stdClass {
        $result = $this->call($httpMethod, $path, $parameters, $body);
        if ($result === null) {
            throw new ApiException('No response body found.');
        }

        return $this->unwrap($result, $key);
    }

    protected function unwrap(stdClass $data, ?string $key): stdClass
    {
        $value = $key === null ? null : ($data->{$key} ?? null);

        return $value instanceof stdClass ? $value : $data;
    }
}
