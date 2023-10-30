<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\BaseCollection;
use stdClass;

abstract class CollectionEndpointAbstract extends EndpointAbstract
{
    abstract protected function getResourceCollectionObject(stdClass|null $_pagination, array $filters = []): BaseCollection;
}
