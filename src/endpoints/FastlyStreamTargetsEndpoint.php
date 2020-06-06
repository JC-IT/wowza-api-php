<?php

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\FastlyStreamTarget;
use JCIT\wowza\resources\FastlyStreamTargetCollection;
use JCIT\wowza\resources\StreamTarget;
use JCIT\wowza\resources\StreamTargetCollection;

/**
 * Class FastlyStreamTargetsEndpoint
 * @package JCIT\wowza\endpoints
 */
class FastlyStreamTargetsEndpoint extends StreamTargetEndpoint
{
    protected $resourcePath = 'stream_targets/fastly';

    /**
     * @return FastlyStreamTarget
     */
    protected function getResourceObject(): StreamTarget
    {
        return new FastlyStreamTarget($this->client);
    }

    /**
     * @param \stdClass $_pagination
     * @param array $filters
     * @return FastlyStreamTargetCollection
     */
    protected function getResourceCollectionObject($_pagination, $filters = []): StreamTargetCollection
    {
        return new FastlyStreamTargetCollection($_pagination, $this, $filters);
    }
}