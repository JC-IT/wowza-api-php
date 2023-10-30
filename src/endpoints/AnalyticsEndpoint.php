<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\resources\BaseResource;
use JCIT\wowza\resources\LiveStream;
use JCIT\wowza\resources\LiveStreamCollection;
use JCIT\wowza\resources\LiveStreamStats;
use JCIT\wowza\resources\ResourceFactory;
use JCIT\wowza\resources\ViewerStats;

abstract class AnalyticsEndpoint extends EndpointAbstract
{
    protected string $resourcePath = 'analytic';
    protected string $subResourcePath;

    protected function getResourceObject(): BaseResource
    {
        return new ViewerStats($this->client);
    }

    public function getResourcePath($pluralize = null): string
    {
        return parent::getResourcePath($pluralize) . '/' . $this->subResourcePath;
    }
}
