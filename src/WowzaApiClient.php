<?php

namespace JCIT\wowza;

use Composer\CaBundle\CaBundle;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\RequestOptions;
use JCIT\wowza\exceptions\ApiException;

/**
 * Class WowzaApiClient
 * @package JCIT\wowza
 */
class WowzaApiClient
{
    /**
     * Endpoint of the remote API.
     */
    const API_ENDPOINT = '';

    /**
     * Version of the remote API.
     */
    const API_VERION = 'v1.4';

    const HTTP_GET = 'GET';
    const HTTP_POST = 'POST';
    const HTTP_DELETE = 'DELETE';
    const HTTP_PATCH = 'PATCH';

    /**
     * Default response timeout (in seconds).
     */
    const TIMEOUT = 10;

    /**
     * @var string
     */
    protected $accessKey;

    /**
     * @var string
     */
    protected $apiEndpoint = self::API_ENDPOINT;

    /**
     * @var string
     */
    protected $apiKey;

    /**
     * @var ClientInterface
     */
    protected $httpClient;

    /**
     * @var Response
     */
    protected $lastResponse;

    /**
     * @var array
     */
    protected $versionStrings = [];

    /**
     * WowzaApiClient constructor.
     * @param ClientInterface|null $httpClient
     */
    public function __construct(ClientInterface $httpClient = null)
    {
        $this->httpClient = $httpClient
            ? $httpClient
            : new Client([
                RequestOptions::VERIFY => CaBundle::getBundledCaBundlePath(),
                RequestOptions::TIMEOUT => self::TIMEOUT,
            ]);

//        $this->addVersionString("Mollie/" . self::CLIENT_VERSION);
        $this->addVersionString("PHP/" . phpversion());
        $this->addVersionString("Guzzle/" . ClientInterface::VERSION);
    }

    /**
     * @param string $versionString
     *
     * @return WowzaApiClient
     */
    public function addVersionString($versionString): WowzaApiClient
    {
        $this->versionStrings[] = str_replace([" ", "\t", "\n", "\r"], '-', $versionString);
        return $this;
    }

    /**
     * @param string $accessKey
     * @return $this
     */
    public function setAccessKey(string $accessKey): WowzaApiClient
    {
        $accessKey = trim($accessKey);

        if (!preg_match('/^\w{64}$/', $accessKey)) {
            throw new ApiException("Invalid access key: '{$accessKey}'. An access key must be 64 characters long.");
        }

        $this->accessKey = $accessKey;
        return $this;
    }

    /**
     * @param string $apiKey
     * @return $this
     */
    public function setApiKey(string $apiKey): WowzaApiClient
    {
        $apiKey = trim($apiKey);

        if (!preg_match('/^\w{64}$/', $apiKey)) {
            throw new ApiException("Invalid API key: '{$apiKey}'. An API key must be 64 characters long.");
        }

        $this->apiKey = $apiKey;
        return $this;
    }
}