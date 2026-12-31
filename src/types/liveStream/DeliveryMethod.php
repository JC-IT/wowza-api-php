<?php

declare(strict_types=1);

namespace JCIT\wowza\types\liveStream;

class DeliveryMethod
{
    public const string PULL = 'pull';
    public const string CDN = 'cdn';
    public const string PUSH = 'push';
}
