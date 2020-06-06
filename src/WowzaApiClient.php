<?php

namespace JCIT\wowza;

use Composer\CaBundle\CaBundle;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\RequestOptions;
use JCIT\wowza\endpoints\FastlyStreamTargetsEndpoint;
use JCIT\wowza\endpoints\LiveStreamEndpoint;
use JCIT\wowza\exceptions\ApiException;
use Psr\Http\Message\ResponseInterface;

/**
 * Class WowzaApiClient
 * @package JCIT\wowza
 */
class WowzaApiClient
{
    /**
     * Endpoint of the remote API.
     */
    const API_ENDPOINT = 'https://api.cloud.wowza.com/api';

    /**
     * Endpoint of the remote sandbox API.
     */
    const API_SANDBOX_ENDPOINT = 'https://sandbox.cloud.wowza.com/api';

    /**
     * Version of the remote API.
     */
    const API_VERSION = 'v1.4';

    const HTTP_GET = 'GET';
    const HTTP_POST = 'POST';
    const HTTP_DELETE = 'DELETE';
    const HTTP_PATCH = 'PATCH';
    const HTTP_PUT = 'PUT';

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
     * @var bool
     */
    public $sandbox = false;

    /** Endpoints */

    /**
     * @var FastlyStreamTargetsEndpoint
     */
    public $fastlyStreamTargets;

    /**
     * @var LiveStreamEndpoint
     */
    public $liveStreams;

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

        $this->initializeEndpoints();
    }

    /**
     * @return Response|null
     */
    public function getLastResponse(): ?Response
    {
        return $this->lastResponse;
    }

    protected function initializeEndpoints(): void
    {
        $this->fastlyStreamTargets = new FastlyStreamTargetsEndpoint($this);
        $this->liveStreams = new LiveStreamEndpoint($this);
    }

    /**
     * Parse the PSR-7 Response body
     *
     * @param ResponseInterface $response
     * @return \stdClass|null
     * @throws ApiException
     */
    private function parseResponseBody(ResponseInterface $response)
    {
        $body = (string) $response->getBody();
        if (empty($body)) {
            throw new ApiException("No response body found.");
        }

        $object = @json_decode($body);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ApiException("Unable to decode Wowza response: '{$body}'.");
        }

        if ($response->getStatusCode() >= 400) {
            throw ApiException::createFromResponse($response);
        }

        return $object;
    }

    /**
     * @param $httpMethod
     * @param $apiMethod
     * @param null $httpBody
     * @return mixed
     * @throws ApiException
     */
    public function performHttpCall($httpMethod, $apiMethod, $httpBody = null)
    {
        $url = $this->apiEndpoint . "/" . self::API_VERSION . "/" . $apiMethod;

        return $this->performHttpCallToFullUrl($httpMethod, $url, $httpBody);
    }

    public function performHttpCallToFullUrl($httpMethod, $url, $httpBody = null)
    {
        if (empty($this->apiKey) || empty($this->accessKey)) {
            throw new ApiException("You must have set an API key and an access key.");
        }

        $path = rtrim(parse_url($url)['path'], '/');
        $timestamp = (new \DateTime())->getTimestamp();
        $signature = hash_hmac('sha256', implode(':', [$timestamp, $path, $this->apiKey]), $this->apiKey);

        $headers = [
            'Accept' => "application/json",
            'Content-Type' => "application/json",
            'wsc-access-key' => $this->accessKey,
            'wsc-timestamp' => $timestamp,
            'wsc-signature' => $signature,
        ];

        $request = new Request($httpMethod, $url, $headers, $httpBody);

        try {
            $response = $this->httpClient->send($request, ['http_errors' => false]);
            $this->lastResponse = $response;
        } catch (RequestException $e) {
            throw ApiException::createFromGuzzleException($e);
        }

        if (!$response) {
            throw new ApiException("Did not receive API response.");
        }

        return $this->parseResponseBody($response);
    }

    /**
     * @param string $apiEndpoint
     * @return $this
     */
    public function setApiEndpoint(string $apiEndpoint): WowzaApiClient
    {
        $this->apiEndpoint = rtrim(trim($apiEndpoint), '/');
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