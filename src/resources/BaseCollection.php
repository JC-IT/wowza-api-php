<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

abstract class BaseCollection extends \ArrayObject
{
    public stdClass $_pagination;

    public function __construct(stdClass $_pagination)
    {
        $this->_pagination = $_pagination;
        parent::__construct();
    }

    abstract public function getCollectionResourceName(): ?string;
}
