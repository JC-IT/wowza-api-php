<?php

declare(strict_types=1);

namespace JCIT\wowza\resources;

class FastlyStreamTarget extends StreamTarget
{
    public bool $force_ssl_playback;
    public string $geoblock_by_location;
    public string $geoblock_country_codes;
    public bool $geoblock_enabled;
    public string $geoblock_ip_addresses;
    public string $geoblock_ip_override;
    public string $playback_url;
    public string $state;
    public bool $token_auth_enabled;
    public string $token_auth_shared_secret;
    public bool $token_auth_playlist_only;
}
