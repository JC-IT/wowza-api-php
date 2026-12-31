<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class Schedule extends BaseResource
{
    public ?string $action_type = null;
    public ?string $created_at = null;
    public ?string $end_repeat = null;
    public ?string $id = null;
    public ?string $name = null;
    public ?string $recurrence_data = null;
    public ?string $recurrence_type = null;
    public ?string $start_repeat = null;
    public ?string $start_transcoder = null;
    public ?string $state = null;
    public ?string $stop_transcoder = null;
    public ?string $time_zone = null;
    public ?string $transcoder_id = null;
    public ?string $transcoder_name = null;
    public ?string $updated_at = null;
}
