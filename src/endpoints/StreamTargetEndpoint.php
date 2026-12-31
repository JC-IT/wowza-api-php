<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\CustomStreamTarget;
use JCIT\wowza\resources\StreamTarget;
use JCIT\wowza\resources\WowzaCdnStreamTarget;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * Stream targets of every type
 *
 * @extends ResourceEndpointAbstract<StreamTarget>
 */
class StreamTargetEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'stream_targets';
    protected const string RESOURCE_KEY = 'stream_target';

    protected function createResource(stdClass $data): StreamTarget
    {
        return new StreamTarget($data);
    }

    /**
     * @return StreamTarget a CustomStreamTarget or WowzaCdnStreamTarget when it is one of those types
     */
    public function get(string $id): StreamTarget
    {
        $result = $this->callForData(WowzaApiClient::HTTP_GET, ['stream_targets', $id]);

        return match (true) {
            isset($result->stream_target_custom) =>
                new CustomStreamTarget($this->unwrap($result, 'stream_target_custom')),
            isset($result->stream_target_wowza_cdn) =>
                new WowzaCdnStreamTarget($this->unwrap($result, 'stream_target_wowza_cdn')),
            isset($result->stream_target_facebook) =>
                new StreamTarget($this->unwrap($result, 'stream_target_facebook')),
            default => new StreamTarget($this->unwrap($result, 'stream_target_linkedin')),
        };
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<StreamTarget>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['stream_targets'], $page, $perPage, $parameters);
    }

    public function regenerateConnectionCode(string $id): StreamTarget
    {
        return $this->callForResource(
            WowzaApiClient::HTTP_PUT,
            ['stream_targets', $id, 'regenerate_connection_code']
        );
    }
}
