<?php

declare(strict_types=1);

namespace JCIT\wowza;

use Composer\CaBundle\CaBundle;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use JCIT\wowza\endpoints\analytics\IngestEndpoint;
use JCIT\wowza\endpoints\analytics\ViewersEndpoint;
use JCIT\wowza\endpoints\FastlyStreamTargetsEndpoint;
use JCIT\wowza\endpoints\LiveStreamEndpoint;
use JCIT\wowza\endpoints\PlaybackTokenKeysEndpoint;
use JCIT\wowza\endpoints\VideosEndpoint;
use JCIT\wowza\exceptions\ApiException;
use Psr\Http\Message\ResponseInterface;

class WowzaApiClient
{
    /**
     * Endpoint of the remote API.
     */
    const string API_ENDPOINT = 'https://api.video.wowza.com/api';

    const string HTTP_GET = 'GET';
    const string HTTP_POST = 'POST';
    const string HTTP_DELETE = 'DELETE';
    const string HTTP_PATCH = 'PATCH';
    const string HTTP_PUT = 'PUT';

    /**
     * Default response timeout (in seconds).
     */
    const int TIMEOUT = 30;

    protected string $accessToken;
    protected string $apiEndpoint = self::API_ENDPOINT;
    public string $apiVersion = 'v2.0';
    protected ClientInterface $httpClient;
    protected ResponseInterface $lastResponse;
    public bool $sandbox = false;

    /** Endpoints */
    public FastlyStreamTargetsEndpoint $fastlyStreamTargets;
    public IngestEndpoint $ingestAnalytics;
    public LiveStreamEndpoint $liveStreams;
    public PlaybackTokenKeysEndpoint $playbackTokenKeys;
    public VideosEndpoint $videos;
    public ViewersEndpoint $viewersAnalytics;

    public function __construct(ClientInterface $httpClient = null)
    {
        $this->httpClient = $httpClient
            ?? new Client([
                RequestOptions::VERIFY => CaBundle::getBundledCaBundlePath(),
                RequestOptions::TIMEOUT => self::TIMEOUT,
            ]);

        $this->initializeEndpoints();
    }

    public function getLastResponse(): ?ResponseInterface
    {
        return $this->lastResponse;
    }

    protected function initializeEndpoints(): void
    {
        $this->fastlyStreamTargets = new FastlyStreamTargetsEndpoint($this);
        $this->ingestAnalytics = new IngestEndpoint($this);
        $this->liveStreams = new LiveStreamEndpoint($this);
        $this->playbackTokenKeys = new PlaybackTokenKeysEndpoint($this);
        $this->videos = new VideosEndpoint($this);
        $this->viewersAnalytics = new ViewersEndpoint($this);
    }

    private function parseResponseBody(ResponseInterface $response): \stdClass|null
    {
        $body = (string) $response->getBody();
        if (empty($body)) {
            return null;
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
        $url = $this->apiEndpoint . "/" . $this->apiVersion . "/" . $apiMethod;

        return $this->performHttpCallToFullUrl($httpMethod, $url, $httpBody);
    }

    public function performHttpCallToFullUrl($httpMethod, $url, $httpBody = null)
    {
        if (empty($this->accessToken)) {
            throw new ApiException("You must have set an access token.");
        }

//        $path = rtrim(parse_url($url)['path'], '/');
//        $timestamp = (new \DateTime())->getTimestamp();
//        $signature = hash_hmac('sha256', implode(':', [$timestamp, $path, $this->apiKey]), $this->apiKey);

        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->accessToken,
        ];

        $request = new Request($httpMethod, $url, $headers, $httpBody);

        try {
            $response = $this->httpClient->send($request, ['http_errors' => false]);
//            echo '<pre>' . ((string) $response->getBody()) . '</pre>';die();
            $this->lastResponse = $response;
        } catch (RequestException $e) {
            throw ApiException::createFromGuzzleException($e);
        }

        if (!$response) {
            throw new ApiException("Did not receive API response.");
        }

        return $this->parseResponseBody($response);
    }

    public function setApiEndpoint(string $apiEndpoint): WowzaApiClient
    {
        $this->apiEndpoint = rtrim(trim($apiEndpoint), '/');
        return $this;
    }

    public function setAccessToken(string $accessToken): WowzaApiClient
    {
        $accessToken = trim($accessToken);

//        if (!preg_match('/^\w{64}$/', $accessKey)) {
//            throw new ApiException("Invalid access key: '{$accessKey}'. An access key must be 64 characters long.");
//        }

        $this->accessToken = $accessToken;
        return $this;
    }
}
