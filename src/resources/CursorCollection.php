<?php

namespace JCIT\wowza\resources;

use JCIT\wowza\endpoints\EndpointAbstract;

/**
 * Class CursorCollection
 * @package JCIT\wowza\resources
 */
abstract class CursorCollection extends BaseCollection
{
    /**
     * @var EndpointAbstract
     */
    protected $endpoint;

    /**
     * @var array
     */
    protected $filters;

    /**
     * @param \stdClass $_pagination
     * @param EndpointAbstract $endpoint
     * @param array $filters
     */
    final public function __construct($_pagination, EndpointAbstract $endpoint, $filters = [])
    {
        parent::__construct($_pagination);

        $this->endpoint = $endpoint;
        $this->filters = $filters;
    }

    /**
     * @return BaseResource
     */
    abstract protected function createResourceObject();

    /**
     * Return the next set of resources when available
     *
     * @return CursorCollection|null
     */
    final public function next()
    {
        if (!$this->hasNext() || !method_exists($this->endpoint, 'list')) {
            return null;
        }

        return $this->endpoint->list($this->_pagination->page + 1, $this->_pagination->per_page, $this->filters);
    }

    /**
     * Return the previous set of resources when available
     *
     * @return CursorCollection|null
     */
    final public function previous()
    {
        if (!$this->hasPrevious() || !method_exists($this->endpoint, 'list')) {
            return null;
        }

        return $this->endpoint->list($this->_pagination->page - 1, $this->_pagination->per_page, $this->filters);
    }

    /**
     * Determine whether the collection has a next page available.
     *
     * @return bool
     */
    public function hasNext()
    {
        return isset($this->_pagination) && $this->_pagination->page < $this->_pagination->total_pages;
    }

    /**
     * Determine whether the collection has a previous page available.
     *
     * @return bool
     */
    public function hasPrevious()
    {
        return isset($this->_pagination) && $this->_pagination->page > 1;
    }
}