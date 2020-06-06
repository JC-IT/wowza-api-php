<?php

namespace JCIT\wowza\resources;

/**
 * Class FastlyStreamTarget
 * @package JCIT\wowza\resources
 */
class FastlyStreamTarget extends StreamTarget
{
    /**
     * @var bool
     */
    public $force_ssl_playback;

    /**
     * @var string
     */
    public $geoblock_by_location;

    /**
     * @var string
     */
    public $geoblock_country_codes;

    /**
     * @var bool
     */
    public $geoblock_enabled;

    /**
     * @var string
     */
    public $geoblock_ip_addresses;

    /**
     * @var string
     */
    public $geoblock_ip_override;

    /**
     * @var string
     */
    public $playback_url;

    /**
     * @var string
     */
    public $state;

    /**
     * @var boolean
     */
    public $token_auth_enabled;

    /**
     * @var string
     */
    public $token_auth_shared_secret;

    /**
     * @var boolean
     */
    public $token_auth_playlist_only;
}