<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class VideoCollection extends CursorCollection
{
    public function getCollectionResourceName(): string
    {
        return 'videos';
    }

    protected function createResourceObject(): Video
    {
        return new Video($this->client);
    }
}
