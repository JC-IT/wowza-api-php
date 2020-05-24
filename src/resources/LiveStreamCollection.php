<?php

namespace JCIT\wowza\resources;

use JCIT\wowza\resources\CursorCollection;

/**
 * Class LiveStreamCollection
 * @package JCIT\wowza\resources
 */
class LiveStreamCollection extends CursorCollection
{
    /**
     * @return string
     */
    public function getCollectionResourceName()
    {
        return 'liveStreams';
    }

    /**
     * @return LiveStream
     */
    protected function createResourceObject()
    {
        return new LiveStream($this->client);
    }
}