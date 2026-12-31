<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints\analytics;

use JCIT\wowza\endpoints\EndpointAbstract;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * Quality of experience, only available with an annual subscription.
 * Returns the data as is, since every report has other fields.
 * Multiple ids are separated by commas.
 */
class QualityOfExperienceEndpoint extends EndpointAbstract
{
    /**
     * @param array<string, mixed> $parameters
     */
    public function errorDensityAccount(array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'error_density', 'account'],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function errorDensityMedia(string $id, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'error_density', 'media', $id],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function errorDrilldown(array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['analytics', 'qoe', 'errors', 'drilldown'], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function errorDrilldownTrend(string $errorCode, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'errors', 'drilldown_trend', $errorCode],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function errorFreeSessionsAccount(array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'error_free_sessions', 'account'],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function errorFreeSessionsMedia(string $id, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'error_free_sessions', 'media', $id],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function errorMediaDetail(string $errorCode, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'errors', 'detail', 'media', $errorCode],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function errorMessageDetail(string $errorCode, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'errors', 'detail', 'message', $errorCode],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function errorResourcesDetail(string $errorCode, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'errors', 'detail', 'resources', $errorCode],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function rebufferCountAccount(array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'rebuffer_count', 'account'],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function rebufferCountDrilldown(array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'rebuffer_count', 'drilldown'],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function rebufferCountDrilldownTrend(string $ids, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'rebuffer_count', 'drilldown_trend', $ids],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function rebufferCountMedia(string $id, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'rebuffer_count', 'media', $id],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function rebufferTimeAccount(array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'rebuffer_time', 'account'],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function rebufferTimeDrilldown(array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'rebuffer_time', 'drilldown'],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function rebufferTimeDrilldownTrend(string $ids, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'rebuffer_time', 'drilldown_trend', $ids],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function rebufferTimeMedia(string $id, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'rebuffer_time', 'media', $id],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function videoStartTimeAccount(array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'video_start_time', 'account'],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function videoStartTimeDrilldown(array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'video_start_time', 'drilldown'],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function videoStartTimeDrilldownTrend(string $ids, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'video_start_time', 'drilldown_trend', $ids],
            $parameters
        );
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function videoStartTimeMedia(string $id, array $parameters = []): stdClass
    {
        return $this->callForData(
            WowzaApiClient::HTTP_GET,
            ['analytics', 'qoe', 'video_start_time', 'media', $id],
            $parameters
        );
    }
}
