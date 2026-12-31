<?php

declare(strict_types=1);

namespace JCIT\wowza\tests\unit\resources;

use Codeception\Test\Unit;
use JCIT\wowza\resources\LiveStream;

class BaseResourceTest extends Unit
{
    public function testData(): void
    {
        $data = (object) [
            'asset_id' => 12,
            'embed_code' => null,
            'name' => 'Test',
            'new_field' => 'new',
            'rawData' => 'test',
            'width' => '640',
        ];
        $liveStream = new LiveStream($data);

        $this->assertSame('Test', $liveStream->name);
        $this->assertNull($liveStream->embed_code);
        $this->assertNull($liveStream->state);
        // Converted to the type of the property
        $this->assertSame('12', $liveStream->asset_id);
        $this->assertSame(640, $liveStream->width);
        // Not known by this package
        $this->assertSame('new', get_object_vars($liveStream)['new_field']);
        $this->assertSame($data, $liveStream->getRawData());
    }

    public function testUnexpectedType(): void
    {
        $liveStream = new LiveStream((object) ['hosted_page' => [], 'state' => 'started', 'width' => 'auto']);

        $this->assertNull($liveStream->hosted_page);
        $this->assertNull($liveStream->width);
        $this->assertSame('started', $liveStream->state);
        $this->assertSame('auto', $liveStream->getRawData()->width);
    }

    public function testJson(): void
    {
        $json = json_decode(json_encode(new LiveStream((object) ['id' => 'abc']), JSON_THROW_ON_ERROR), true);

        $this->assertSame(['id' => 'abc'], array_filter($json));
    }
}
