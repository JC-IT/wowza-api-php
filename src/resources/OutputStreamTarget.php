<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class OutputStreamTarget extends BaseResource
{
    public ?string $created_at = null;
    public ?string $id = null;
    public ?stdClass $stream_target = null;
    public ?string $stream_target_id = null;
    public ?string $target_state = null;
    public ?string $updated_at = null;
    public ?bool $use_stream_target_backup_url = null;
}
