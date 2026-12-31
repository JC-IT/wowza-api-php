<?php

declare(strict_types=1);

namespace JCIT\wowza;

use Composer\CaBundle\CaBundle;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use JCIT\wowza\endpoints\analytics\EngagementEndpoint;
use JCIT\wowza\endpoints\analytics\IngestEndpoint;
use JCIT\wowza\endpoints\analytics\PopularityEndpoint;
use JCIT\wowza\endpoints\analytics\QualityOfExperienceEndpoint;
use JCIT\wowza\endpoints\analytics\ViewersEndpoint;
use JCIT\wowza\endpoints\CategoryEndpoint;
use JCIT\wowza\endpoints\CustomStreamTargetEndpoint;
use JCIT\wowza\endpoints\LiveStreamEndpoint;
use JCIT\wowza\endpoints\OutputStreamTargetEndpoint;
use JCIT\wowza\endpoints\PlaybackTokenKeyEndpoint;
use JCIT\wowza\endpoints\PropertyEndpoint;
use JCIT\wowza\endpoints\RealTimeStreamEndpoint;
use JCIT\wowza\endpoints\ScheduleEndpoint;
use JCIT\wowza\endpoints\StreamSourceEndpoint;
use JCIT\wowza\endpoints\StreamTargetEndpoint;
use JCIT\wowza\endpoints\TranscoderEndpoint;
use JCIT\wowza\endpoints\TranscoderOutputEndpoint;
use JCIT\wowza\endpoints\TranscoderUptimeEndpoint;
use JCIT\wowza\endpoints\UsageEndpoint;
use JCIT\wowza\endpoints\VideoEndpoint;
use JCIT\wowza\endpoints\WowzaCdnStreamTargetEndpoint;
use JCIT\wowza\endpoints\WowzaStreamSourceEndpoint;
use JCIT\wowza\exceptions\ApiException;
use Psr\Http\Message\ResponseInterface;
use stdClass;

/**
 * Client for the REST API of Wowza Video: https://developer.wowza.com/docs/wowza-video/api/video/openapi
 */
class WowzaApiClient
{
    public const string API_ENDPOINT = 'https://api.video.wowza.com/api';
    public const string API_VERSION = 'v2.0';

    public const string HTTP_DELETE = 'DELETE';
    public const string HTTP_GET = 'GET';
    public const string HTTP_PATCH = 'PATCH';
    public const string HTTP_POST = 'POST';
    public const string HTTP_PUT = 'PUT';

    /**
     * Default response timeout (in seconds).
     */
    public const int TIMEOUT = 30;

    public readonly CategoryEndpoint $categories;
    public readonly CustomStreamTargetEndpoint $customStreamTargets;
    public readonly EngagementEndpoint $engagementAnalytics;
    public readonly IngestEndpoint $ingestAnalytics;
    public readonly LiveStreamEndpoint $liveStreams;
    public readonly OutputStreamTargetEndpoint $outputStreamTargets;
    public readonly PlaybackTokenKeyEndpoint $playbackTokenKeys;
    public readonly PopularityEndpoint $popularityAnalytics;
    public readonly QualityOfExperienceEndpoint $qualityOfExperienceAnalytics;
    public readonly RealTimeStreamEndpoint $realTimeStreams;
    public readonly ScheduleEndpoint $schedules;
    public readonly StreamSourceEndpoint $streamSources;
    public readonly PropertyEndpoint $streamTargetProperties;
    public readonly StreamTargetEndpoint $streamTargets;
    public readonly TranscoderOutputEndpoint $transcoderOutputs;
    public readonly PropertyEndpoint $transcoderProperties;
    public readonly TranscoderEndpoint $transcoders;
    public readonly TranscoderUptimeEndpoint $transcoderUptimes;
    public readonly UsageEndpoint $usage;
    public readonly VideoEndpoint $videos;
    public readonly ViewersEndpoint $viewersAnalytics;
    public readonly WowzaCdnStreamTargetEndpoint $wowzaCdnStreamTargets;
    public readonly WowzaStreamSourceEndpoint $wowzaStreamSources;

    private string $accessToken = '';
    private string $apiEndpoint = self::API_ENDPOINT;
    private readonly ClientInterface $httpClient;
    private ?ResponseInterface $lastResponse = null;

    public function __construct(?ClientInterface $httpClient = null)
    {
        $this->httpClient = $httpClient
            ?? new Client([
                RequestOptions::VERIFY => CaBundle::getBundledCaBundlePath(),
                RequestOptions::TIMEOUT => self::TIMEOUT,
            ]);

        $this->categories = new CategoryEndpoint($this);
        $this->customStreamTargets = new CustomStreamTargetEndpoint($this);
        $this->engagementAnalytics = new EngagementEndpoint($this);
        $this->ingestAnalytics = new IngestEndpoint($this);
        $this->liveStreams = new LiveStreamEndpoint($this);
        $this->outputStreamTargets = new OutputStreamTargetEndpoint($this);
        $this->playbackTokenKeys = new PlaybackTokenKeyEndpoint($this);
        $this->popularityAnalytics = new PopularityEndpoint($this);
        $this->qualityOfExperienceAnalytics = new QualityOfExperienceEndpoint($this);
        $this->realTimeStreams = new RealTimeStreamEndpoint($this);
        $this->schedules = new ScheduleEndpoint($this);
        $this->streamSources = new StreamSourceEndpoint($this);
        $this->streamTargetProperties = new PropertyEndpoint($this, 'stream_targets');
        $this->streamTargets = new StreamTargetEndpoint($this);
        $this->transcoderOutputs = new TranscoderOutputEndpoint($this);
        $this->transcoderProperties = new PropertyEndpoint($this, 'transcoders');
        $this->transcoders = new TranscoderEndpoint($this);
        $this->transcoderUptimes = new TranscoderUptimeEndpoint($this);
        $this->usage = new UsageEndpoint($this);
        $this->videos = new VideoEndpoint($this);
        $this->viewersAnalytics = new ViewersEndpoint($this);
        $this->wowzaCdnStreamTargets = new WowzaCdnStreamTargetEndpoint($this);
        $this->wowzaStreamSources = new WowzaStreamSourceEndpoint($this);
    }

    public function getLastResponse(): ?ResponseInterface
    {
        return $this->lastResponse;
    }

    private function parseResponse(ResponseInterface $response): ?stdClass
    {
        if ($response->getStatusCode() >= 400) {
            throw ApiException::createFromResponse($response);
        }

        $body = (string) $response->getBody();
        if ($body === '') {
            return null;
        }

        $data = json_decode($body);
        if (!$data instanceof stdClass) {
            throw new ApiException(
                'Unable to decode the response of Wowza.',
                $response->getStatusCode(),
                response: $response
            );
        }

        return $data;
    }

    /**
     * For calls that are not supported by the endpoints
     *
     * @param string $path relative to the version, with the query string
     * @param string|null $body JSON
     * @throws ApiException
     */
    public function performHttpCall(string $httpMethod, string $path, ?string $body = null): ?stdClass
    {
        if ($this->accessToken === '') {
            throw new ApiException('You must have set an access token.');
        }

        $request = new Request(
            $httpMethod,
            $this->apiEndpoint . '/' . self::API_VERSION . '/' . $path,
            [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json',
            ],
            $body
        );

        $this->lastResponse = null;
        try {
            $this->lastResponse = $this->httpClient->send($request, [RequestOptions::HTTP_ERRORS => false]);
        } catch (GuzzleException $e) {
            throw new ApiException($e->getMessage(), $e->getCode(), previous: $e);
        }

        return $this->parseResponse($this->lastResponse);
    }

    /**
     * @param string $accessToken the JSON web token (JWT) of Wowza Video
     */
    public function setAccessToken(#[\SensitiveParameter] string $accessToken): self
    {
        $this->accessToken = trim($accessToken);
        return $this;
    }

    public function setApiEndpoint(string $apiEndpoint): self
    {
        $this->apiEndpoint = rtrim(trim($apiEndpoint), '/');
        return $this;
    }
}
