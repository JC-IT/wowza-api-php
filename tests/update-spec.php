<?php

declare(strict_types=1);

/**
 * Updates tests/_data/spec.json with the parts of the OpenAPI specification of Wowza that are used by the tests, run it with
 * `composer update-spec`. Afterwards the tests fail for everything that is not supported yet.
 */

$url = 'https://developer.wowza.com/_bundle/docs/wowza-video/api/video/@current/openapi.json?download';
$json = file_get_contents($argv[1] ?? $url);
if ($json === false) {
    exit(1);
}
$spec = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

$resolve = static function (array $schema) use ($spec): array {
    while (isset($schema['$ref'])) {
        $schema = $spec['components']['schemas'][basename($schema['$ref'])];
    }
    return $schema;
};
$getProperties = static function (array $schema) use (&$getProperties, $resolve): array {
    $schema = $resolve($schema);
    $result = $schema['properties'] ?? [];
    foreach (['allOf', 'anyOf', 'oneOf'] as $combination) {
        foreach ($schema[$combination] ?? [] as $part) {
            $result = [...$result, ...$getProperties($part)];
        }
    }
    return $result;
};
// The fields of the resources in a request or response, with their type or possible values
$getResources = static function (array $content) use ($getProperties, $resolve): array {
    $result = [];
    foreach ($getProperties($content['application/json']['schema'] ?? []) as $name => $schema) {
        $schema = $resolve($schema);
        $isList = ($schema['type'] ?? null) === 'array';
        if ($isList) {
            $schema = $schema['items'] ?? [];
            $schema = array_is_list($schema) ? ($schema[0] ?? []) : $schema;
        }
        $fields = [];
        foreach ($getProperties($schema) as $field => $fieldSchema) {
            $fieldSchema = $resolve($fieldSchema);
            $isEnum = ($fieldSchema['type'] ?? null) === 'string' && isset($fieldSchema['enum']);
            $fields[$field] = $isEnum ? $fieldSchema['enum'] : $fieldSchema['type'] ?? 'mixed';
        }
        ksort($fields);
        // Not every value is a resource, for example the token
        $result[$name . ($isList ? '[]' : '')] = $fields ?: $schema['type'] ?? 'mixed';
    }
    return $result;
};

$operations = [];
foreach ($spec['paths'] as $path => $methods) {
    foreach (array_intersect_key($methods, array_flip(['delete', 'get', 'patch', 'post', 'put'])) as $method => $operation) {
        $response = $operation['responses']['200'] ?? $operation['responses']['201'] ?? [];
        $operations[strtoupper($method) . ' ' . $path] = [
            'request' => $getResources($operation['requestBody']['content'] ?? []),
            'response' => $getResources($response['content'] ?? []),
        ];
    }
}
ksort($operations);

file_put_contents(
    __DIR__ . '/_data/spec.json',
    json_encode(
        ['version' => $spec['info']['version'], 'operations' => $operations],
        JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES
    ) . PHP_EOL
);
echo count($operations) . ' operations' . PHP_EOL;
