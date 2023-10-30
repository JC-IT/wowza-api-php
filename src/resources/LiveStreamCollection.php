<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class LiveStreamCollection extends CursorCollection
{
    public function getCollectionResourceName(): string
    {
        return 'liveStreams';
    }

    protected function createResourceObject(): LiveStream
    {
        return new LiveStream($this->client);
    }
}
