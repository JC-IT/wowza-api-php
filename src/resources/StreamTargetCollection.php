<?php

namespace JCIT\wowza\resources;

/**
 * Class StreamTargetCollection
 * @package JCIT\wowza\resources
 */
class StreamTargetCollection extends CursorCollection
{
    /**
     * @return string
     */
    public function getCollectionResourceName()
    {
        return 'streamTargets';
    }

    /**
     * @return StreamTarget
     */
    protected function createResourceObject()
    {
        return new StreamTarget($this->client);
    }
}