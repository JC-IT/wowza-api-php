<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class TranscoderUptime extends BaseResource
{
    public ?bool $billed = null;
    public ?string $created_at = null;
    public ?string $ended_at = null;
    public ?string $id = null;
    public ?bool $running = null;
    public ?string $started_at = null;
    public ?string $transcoder_id = null;
    public ?string $updated_at = null;
}
