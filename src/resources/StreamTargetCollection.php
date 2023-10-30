<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class StreamTargetCollection extends CursorCollection
{
    public function getCollectionResourceName(): string
    {
        return 'streamTargets';
    }

    protected function createResourceObject(): StreamTarget
    {
        return new StreamTarget($this->client);
    }
}
