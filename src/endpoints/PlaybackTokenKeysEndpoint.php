<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\PlaybackTokenKey;
use JCIT\wowza\resources\PlaybackTokenKeyCollection;
use JCIT\wowza\resources\ResourceFactory;

class PlaybackTokenKeysEndpoint extends CollectionEndpointAbstract
{
    protected string $resourcePath = 'playback_tokens/key';

    public function create(array $data = [], array $filters = []): PlaybackTokenKey
    {
        return $this->rest_create(['playback_token_key' => $data], $filters);
    }

    public function delete(string $id, array $data = []): null
    {
        return $this->rest_delete($id, $data);
    }

    protected function getResourceObject(): PlaybackTokenKey
    {
        return new PlaybackTokenKey($this->client);
    }

    protected function getResourceCollectionObject(\stdClass|null $_pagination, array $filters = []): PlaybackTokenKeyCollection
    {
        return new PlaybackTokenKeyCollection($_pagination, $this, $filters);
    }

    public function getResultResourcePath($pluralize = null): string
    {
        return 'playback_token_key' . (($pluralize ?? $this->resourcePathPluralize) ? 's' : '');
    }

    public function list(int $page = 1, int $perPage = null, array $parameters = []): PlaybackTokenKeyCollection
    {
        return $this->rest_list($page, $perPage, $parameters);
    }

    /**
     * https://developer.wowza.com/docs/wowza-video/api/video/openapi/advanced_token_authentication/createplaybacktoken
     */
    public function token(string $playback_token_key_id, int $expiration, array $data = [], array $filters = []): string
    {
        $result = $this->client->performHttpCall(
            self::REST_CREATE,
            explode('/', $this->getResourcePath())[0] . $this->buildQueryString($filters),
            $this->parseRequestBody([
                'key_id' => $playback_token_key_id,
                'exp' => $expiration,
                ...$data,
            ])
        );

        return $result->token;
    }
}
