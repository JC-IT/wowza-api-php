<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\FastlyStreamTarget;
use JCIT\wowza\resources\FastlyStreamTargetCollection;
use JCIT\wowza\resources\StreamTargetCollection;

class FastlyStreamTargetsEndpoint extends StreamTargetEndpoint
{
    protected string $resourcePath = 'stream_targets/fastly';


    protected function getResourceObject(): FastlyStreamTarget
    {
        return new FastlyStreamTarget($this->client);
    }

    protected function getResourceCollectionObject($_pagination, array $filters = []): StreamTargetCollection
    {
        return new FastlyStreamTargetCollection($_pagination, $this, $filters);
    }
}
