<?php

namespace JCIT\wowza\resources;

/**
 * Class FastlyStreamTargetCollection
 * @package JCIT\wowza\resources
 */
class FastlyStreamTargetCollection extends StreamTargetCollection
{
    /**
     * @return string
     */
    public function getCollectionResourceName()
    {
        return 'fastlyStreamTargets';
    }

    /**
     * @return FastlyStreamTarget
     */
    protected function createResourceObject()
    {
        return new FastlyStreamTarget($this->client);
    }
}