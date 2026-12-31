<?php

declare(strict_types=1);

namespace JCIT\wowza\types\liveStream;

class State
{
    public const string STARTING = 'starting';
    public const string STOPPING = 'stopping';
    public const string STARTED = 'started';
    public const string STOPPED = 'stopped';
    public const string RESETTING = 'resetting';
}
