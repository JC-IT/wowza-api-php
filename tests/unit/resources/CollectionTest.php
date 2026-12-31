<?php

declare(strict_types=1);

namespace JCIT\wowza\tests\unit\resources;

use JCIT\wowza\resources\LiveStream;
use JCIT\wowza\tests\unit\ClientTestCase;

class CollectionTest extends ClientTestCase
{
    /**
     * @return array<string, mixed>
     */
    private function getPage(int $page): array
    {
        return [
            'live_streams' => [['id' => "stream-{$page}"]],
            'pagination' => ['page' => $page, 'per_page' => 1, 'total_pages' => 2, 'total_records' => 2],
        ];
    }

    public function testPages(): void
    {
        $client = $this->createClient(
            $this->createResponse($this->getPage(1)),
            $this->createResponse($this->getPage(2)),
            $this->createResponse($this->getPage(1))
        );

        $first = $client->liveStreams->list(1, 1, ['filter' => 'test']);
        $this->assertCount(1, $first);
        $this->assertInstanceOf(LiveStream::class, $first[0]);
        $this->assertSame(2, $first->getPagination()?->total_records);
        $this->assertFalse($first->hasPrevious());
        $this->assertNull($first->previous());

        $second = $first->next();
        $this->assertNotNull($second);
        $this->assertSame('stream-2', $second[0]?->id);
        $this->assertNull($second->next());
        // The parameters are kept
        $this->assertSame('page=2&per_page=1&filter=test', $this->getRequest(1)->getUri()->getQuery());

        $previous = $second->previous();
        $this->assertNotNull($previous);
        $this->assertSame('stream-1', $previous[0]?->id);
    }

    public function testAll(): void
    {
        $client = $this->createClient(
            $this->createResponse($this->getPage(1)),
            $this->createResponse($this->getPage(2))
        );
        $all = $client->liveStreams->list()->all();

        $ids = [];
        foreach ($all as $liveStream) {
            $ids[] = $liveStream->id;
        }
        $this->assertSame(['stream-1', 'stream-2'], $ids);
    }

    public function testWithoutPagination(): void
    {
        $collection = $this->createClient($this->createResponse(['live_streams' => []]))->liveStreams->list();

        $this->assertCount(0, $collection);
        $this->assertNull($collection->getPagination());
        $this->assertNull($collection->next());
        $this->assertNull($collection->previous());
    }
}
