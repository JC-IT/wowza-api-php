<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class FastlyStreamTargetCollection extends StreamTargetCollection
{
    public function getCollectionResourceName(): string
    {
        return 'fastlyStreamTargets';
    }

    protected function createResourceObject(): FastlyStreamTarget
    {
        return new FastlyStreamTarget($this->client);
    }
}
