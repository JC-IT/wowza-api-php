<?php

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\BaseCollection;

/**
 * Class CollectionEndpointAbstract
 * @package JCIT\wowza\endpoints
 */
abstract class CollectionEndpointAbstract extends EndpointAbstract
{
    /**
     * Get the collection object that is used by this API endpoint. Every API endpoint uses one type of collection object.
     *
     * @param \stdClass|null $_pagination
     * @param array $filters
     *
     * @return BaseCollection
     */
    abstract protected function getResourceCollectionObject($_pagination, $filters = []);
}
