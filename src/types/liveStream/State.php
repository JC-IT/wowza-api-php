<?php

declare(strict_types=1);

namespace JCIT\wowza\types\liveStream;

class State
{
    const STARTED = 'started';
    const STOPPED = 'stopped';
    const STARTING = 'starting';
    const STOPPING = 'stopping';
    const RESETTING = 'resetting';
}
