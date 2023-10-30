<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use JCIT\wowza\endpoints\EndpointAbstract;

abstract class CursorCollection extends BaseCollection
{
    final public function __construct(
        $_pagination,
        protected EndpointAbstract $endpoint,
        protected array $filters = []
    ) {
        parent::__construct($_pagination);
    }

    abstract protected function createResourceObject(): BaseResource;

    /**
     * Return the next set of resources when available
     */
    final public function next(): ?CursorCollection
    {
        if (!$this->hasNext() || !method_exists($this->endpoint, 'list')) {
            return null;
        }

        return $this->endpoint->list($this->_pagination->page + 1, $this->_pagination->per_page, $this->filters);
    }

    /**
     * Return the previous set of resources when available
     */
    final public function previous(): ?CursorCollection
    {
        if (!$this->hasPrevious() || !method_exists($this->endpoint, 'list')) {
            return null;
        }

        return $this->endpoint->list($this->_pagination->page - 1, $this->_pagination->per_page, $this->filters);
    }

    /**
     * Determine whether the collection has a next page available.
     */
    public function hasNext(): bool
    {
        return isset($this->_pagination) && $this->_pagination->page < $this->_pagination->total_pages;
    }

    /**
     * Determine whether the collection has a previous page available.
     */
    public function hasPrevious(): bool
    {
        return isset($this->_pagination) && $this->_pagination->page > 1;
    }
}
