<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\PlaybackTokenKey;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<PlaybackTokenKey>
 */
class PlaybackTokenKeyEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'playback_token_keys';
    protected const string RESOURCE_KEY = 'playback_token_key';

    /**
     * The value of the key is only returned here, not when listing the keys
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data = []): PlaybackTokenKey
    {
        return $this->callForResource(WowzaApiClient::HTTP_POST, ['playback_tokens', 'keys'], data: $data);
    }

    protected function createResource(stdClass $data): PlaybackTokenKey
    {
        return new PlaybackTokenKey($data);
    }

    public function delete(string $id): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['playback_tokens', 'keys', $id]);
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<PlaybackTokenKey>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['playback_tokens', 'keys'], $page, $perPage, $parameters);
    }

    /**
     * Creates a token for the videos with the token behavior ADVANCED_TOKEN
     *
     * https://developer.wowza.com/docs/wowza-video/api/video/openapi/advanced_token_authentication/createplaybacktoken
     *
     * @param int $expiration unix timestamp
     * @param array<string, mixed> $data
     */
    public function token(string $keyId, int $expiration, array $data = []): string
    {
        $result = $this->callForData(
            WowzaApiClient::HTTP_POST,
            ['playback_tokens'],
            body: ['key_id' => $keyId, 'exp' => $expiration, ...$data]
        );
        $token = $result->token ?? null;

        return is_string($token) ? $token : throw new ApiException('The response does not contain a token.');
    }
}
