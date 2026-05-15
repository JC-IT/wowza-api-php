<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class PlaybackTokenKeyCollection extends CursorCollection
{
    public function getCollectionResourceName(): string
    {
        return 'playback_token_key';
    }

    protected function createResourceObject(): PlaybackTokenKey
    {
        return new PlaybackTokenKey($this->client);
    }
}
