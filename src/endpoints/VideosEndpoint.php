<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Video;
use JCIT\wowza\resources\VideoCollection;

class VideosEndpoint extends CollectionEndpointAbstract
{
    protected string $resourcePath = 'video';

    public function get(string $id, array $parameters = []): Video
    {
        return $this->rest_read($id, $parameters);
    }

    protected function getResourceObject(): Video
    {
        return new Video($this->client);
    }

    protected function getResourceCollectionObject(\stdClass|null $_pagination, array $filters = []): VideoCollection
    {
        return new VideoCollection($_pagination, $this, $filters);
    }

    public function list(int $page = 1, int $perPage = null, array $parameters = []): VideoCollection
    {
        return $this->rest_list($page, $perPage, $parameters);
    }
}
