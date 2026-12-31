<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use ArrayObject;
use Closure;
use stdClass;

/**
 * One page of resources
 *
 * @template T of BaseResource
 * @extends ArrayObject<int, T>
 */
class Collection extends ArrayObject
{
    /**
     * @param list<T> $resources
     * @param Closure(int): self<T> $getPage
     */
    public function __construct(
        array $resources,
        private readonly ?stdClass $pagination,
        private readonly Closure $getPage,
    ) {
        parent::__construct($resources);
    }

    /**
     * All resources of this page and the next ones, a page is only requested when it is needed
     *
     * @return \Generator<int, T>
     */
    public function all(): \Generator
    {
        $page = $this;
        while ($page !== null) {
            foreach ($page as $resource) {
                yield $resource;
            }
            $page = $page->next();
        }
    }

    private function getCurrentPage(): int
    {
        return (int) ($this->pagination->page ?? 1);
    }

    /**
     * Contains among others total_records and total_pages, null when the API did not return it
     */
    public function getPagination(): ?stdClass
    {
        return $this->pagination;
    }

    public function hasNext(): bool
    {
        return $this->getCurrentPage() < (int) ($this->pagination->total_pages ?? 1);
    }

    public function hasPrevious(): bool
    {
        return $this->getCurrentPage() > 1;
    }

    /**
     * @return self<T>|null
     */
    public function next(): ?self
    {
        return $this->hasNext() ? ($this->getPage)($this->getCurrentPage() + 1) : null;
    }

    /**
     * @return self<T>|null
     */
    public function previous(): ?self
    {
        return $this->hasPrevious() ? ($this->getPage)($this->getCurrentPage() - 1) : null;
    }
}
