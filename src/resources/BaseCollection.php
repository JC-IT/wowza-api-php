<?php

namespace JCIT\wowza\resources;

/**
 * Class BaseCollection
 * @package JCIT\wowza\resources
 */
abstract class BaseCollection extends \ArrayObject
{
    /**
     * @var \stdClass
     */
    public $_pagination;

    /**
     * @param \stdClass $_pagination
     */
    public function __construct($_pagination)
    {
        $this->_pagination = $_pagination;
        parent::__construct();
    }

    /**
     * @return string|null
     */
    abstract public function getCollectionResourceName();
}
