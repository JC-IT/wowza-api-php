<?php

declare(strict_types=1);

namespace JCIT\wowza\types\liveStream;

class ClosedCaptionType
{
    public const string NONE = 'none';
    public const string PASSTHROUGH = 'passthrough';
    public const string CEA_608_ON_TEXT = 'cea_608_on_text';
    public const string CEA_708_ON_TEXT = 'cea_708_on_text';
    public const string CEA_608_708_ON_TEXT = 'cea_608_708_on_text';
    public const string ON_TEXT_608 = 'on_text_608';
    public const string ON_TEXT_708 = 'on_text_708';
    public const string ON_TEXT_608_708 = 'on_text_608_708';
    public const string CEA = 'cea';
    public const string ON_TEXT = 'on_text';
    public const string BOTH = 'both';
}
