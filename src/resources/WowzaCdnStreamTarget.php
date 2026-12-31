<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

use stdClass;

class WowzaCdnStreamTarget extends StreamTarget
{
    public ?string $custom_origin_region = null;
    public ?string $custom_origin_url = null;
    /** @var list<string>|null */
    public ?array $delivery_protocols = null;
    public ?bool $force_ssl_playback = null;
    public ?string $geoblock_by_location = null;
    public ?string $geoblock_country_codes = null;
    public ?bool $geoblock_enabled = null;
    public ?string $geoblock_ip_addresses = null;
    public ?string $geoblock_ip_override = null;
    public ?stdClass $playback_urls = null;
    public ?bool $referer_allow_empty = null;
    public ?string $referer_domains = null;
    public ?bool $referer_enabled = null;
    public ?string $referer_policy = null;
    public ?string $stream_name = null;
    public ?bool $token_auth_enabled = null;
    public ?bool $token_auth_playlist_only = null;
    public ?string $token_auth_shared_secret = null;
    public ?string $url_suffix = null;
}
