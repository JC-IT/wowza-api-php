<?php

declare(strict_types=1);

namespace JCIT\wowza\tests\unit;

use Closure;
use GuzzleHttp\Psr7\Response;
use JCIT\wowza\resources\BaseResource;
use JCIT\wowza\resources\Collection;
use JCIT\wowza\types;
use JCIT\wowza\WowzaApiClient;

/**
 * Compares the package with the specification of Wowza, update it with `composer update-spec`
 */
class SpecificationTest extends ClientTestCase
{
    /** Operations that are deprecated by Wowza, these are not supported */
    private const string DEPRECATED = '~^\w+ /(asset_tags|assets|players|recordings|usage/storage|usage/vod_streams|vod_streams'
        . '|transcoders/{id}/(recordings|vod_streams))(/|$)~';

    /** Operations that are in the migration guide of Wowza, but not in the specification */
    private const array UNSPECIFIED = ['POST /categories'];

    /** @var array<string, array{request: array<string, mixed>, response: array<string, mixed>}> */
    private static array $operations;

    /**
     * @return array<string, array{request: array<string, mixed>, response: array<string, mixed>}>
     */
    private static function getOperations(): array
    {
        return self::$operations ??= json_decode(
            (string) file_get_contents(__DIR__ . '/../_data/spec.json'),
            true,
            flags: JSON_THROW_ON_ERROR
        )['operations'];
    }

    /**
     * A resource with a value for every field
     *
     * @param array<string, string|list<string>>|list<string>|string $type
     */
    private function createExample(array|string $type): mixed
    {
        if (is_array($type)) {
            $example = [];
            foreach ($type as $field => $fieldType) {
                if (is_int($field)) {
                    // The possible values of a field
                    return $fieldType;
                }
                $example[$field] = $this->createExample($fieldType);
            }

            return (object) $example;
        }

        return match ($type) {
            'array' => ['test'],
            'boolean' => true,
            'integer' => 12,
            'number' => 1.5,
            'object' => (object) ['test' => 'test'],
            default => 'test',
        };
    }

    public function testVersion(): void
    {
        $spec = json_decode((string) file_get_contents(__DIR__ . '/../_data/spec.json'), true);

        $this->assertSame($spec['version'], WowzaApiClient::API_VERSION);
    }

    public function testAllOperationsAreSupported(): void
    {
        $operations = array_filter(
            array_keys(self::getOperations()),
            static fn (string $operation): bool => preg_match(self::DEPRECATED, $operation) === 0
        );

        $this->assertEqualsCanonicalizing([...$operations, ...self::UNSPECIFIED], array_keys(self::calls()));
    }

    /**
     * @dataProvider callsProvider
     * @param Closure(WowzaApiClient): mixed $call
     */
    public function testCall(string $operation, Closure $call): void
    {
        $spec = self::getOperations()[$operation]
            ?? ['request' => ['category' => []], 'response' => ['category' => ['id' => 'string']]];

        $data = [];
        foreach ($spec['response'] as $name => $type) {
            $example = $this->createExample($type);
            $data[rtrim($name, '[]')] = str_ends_with($name, '[]') ? [$example] : $example;
        }
        $client = $this->createClient($data === [] ? new Response(204) : $this->createResponse($data));

        $result = $call($client);

        $request = $this->getRequest();
        $path = (string) preg_replace('~^/api/v2\.0~', '', rawurldecode($request->getUri()->getPath()));
        $this->assertSame($operation, "{$request->getMethod()} {$path}");

        $body = (string) $request->getBody();
        $this->assertSame($spec['request'] === [], $body === '', 'Only send a body when the API expects it.');
        if ($body !== '') {
            $keys = array_map(static fn (string $key): string => rtrim($key, '[]'), array_keys($spec['request']));
            $this->assertSame([], array_diff(array_keys(json_decode($body, true)), $keys));
        }

        if ($result instanceof Collection || is_array($result)) {
            $this->assertCount(1, $result);
            $result = $result[0];
        }
        if ($result instanceof BaseResource) {
            // The first one is the resource, others are for example the pagination
            $this->assertResource((array) reset($spec['response']), $result);
        } elseif ($result === null) {
            $this->assertStringStartsWith('DELETE ', $operation);
        } else {
            $this->assertNotEmpty($result);
        }
    }

    /**
     * @param array<string, string|list<string>> $fields
     */
    private function assertResource(array $fields, BaseResource $resource): void
    {
        if (array_keys($fields) === ['category']) {
            // The items of the list are wrapped
            return;
        }

        foreach ($fields as $field => $type) {
            $this->assertTrue(property_exists($resource::class, $field), $resource::class . " has no {$field}.");
            $this->assertEquals(
                $this->createExample($type),
                get_object_vars($resource)[$field],
                $resource::class . "::\${$field} has another type."
            );
        }
    }

    /**
     * @dataProvider constants
     * @param class-string $class
     */
    public function testConstants(string $class, string $operation, string $part, string $resource, string $field): void
    {
        $this->assertEqualsCanonicalizing(
            self::getOperations()[$operation][$part][$resource][$field],
            array_values((new \ReflectionClass($class))->getConstants())
        );
    }

    /**
     * @return list<array{class-string, string, string, string, string}>
     */
    public static function constants(): array
    {
        $create = ['POST /live_streams', 'request', 'live_stream'];
        $live = ['GET /live_streams/{id}', 'response', 'live_stream'];
        $realTime = ['GET /real_time/{id}', 'response', 'real_time_stream'];
        $schedule = ['GET /schedules/{id}', 'response', 'schedule'];
        $target = ['GET /stream_targets/wowza_cdn/{id}', 'response', 'stream_target_wowza_cdn'];
        $transcoder = ['GET /transcoders/{id}', 'response', 'transcoder'];

        return [
            [types\liveStream\BillingMode::class, ...$create, 'billing_mode'],
            [types\liveStream\BroadcastLocation::class, ...$create, 'broadcast_location'],
            [types\liveStream\ClosedCaptionType::class, ...$create, 'closed_caption_type'],
            [types\liveStream\DeliveryMethod::class, ...$create, 'delivery_method'],
            [types\liveStream\Encoder::class, ...$create, 'encoder'],
            [types\liveStream\ImagePosition::class, ...$create, 'logo_position'],
            [types\liveStream\ImagePosition::class, ...$create, 'watermark_position'],
            [types\liveStream\State::class, ...$live, 'state'],
            [types\liveStream\TranscoderType::class, ...$create, 'transcoder_type'],
            [types\realTimeStream\Region::class, ...$realTime, 'region'],
            [types\realTimeStream\State::class, ...$realTime, 'state'],
            [types\schedule\ActionType::class, ...$schedule, 'action_type'],
            [types\schedule\RecurrenceType::class, ...$schedule, 'recurrence_type'],
            [types\schedule\State::class, ...$schedule, 'state'],
            [types\streamTarget\GeoBlockByLocation::class, ...$target, 'geoblock_by_location'],
            [types\streamTarget\RefererPolicy::class, ...$target, 'referer_policy'],
            [types\streamTarget\State::class, ...$target, 'state'],
            [types\transcoder\Protocol::class, ...$transcoder, 'protocol'],
            [types\video\ClippingMode::class, 'POST /clipping', 'request', 'clipping', 'mode'],
        ];
    }

    public function testStreamTargetTypes(): void
    {
        foreach (['wowza_cdn', 'facebook', 'linkedin'] as $type) {
            $client = $this->createClient($this->createResponse(["stream_target_{$type}" => ['id' => $type]]));
            $this->assertSame($type, $client->streamTargets->get('abc')->id);
        }
    }

    /**
     * @return array<string, array{string, Closure(WowzaApiClient): mixed}>
     */
    public static function callsProvider(): array
    {
        $result = [];
        foreach (self::calls() as $operation => $call) {
            $result[$operation] = [$operation, $call];
        }

        return $result;
    }

    /**
     * @return array<string, Closure(WowzaApiClient): mixed>
     */
    private static function calls(): array
    {
        // phpcs:disable Generic.Files.LineLength
        return [
            'DELETE /categories/{id}' =>
                fn (WowzaApiClient $c) => $c->categories->delete('{id}'),
            'DELETE /live_streams/{id}' =>
                fn (WowzaApiClient $c) => $c->liveStreams->delete('{id}'),
            'DELETE /playback_tokens/keys/{id}' =>
                fn (WowzaApiClient $c) => $c->playbackTokenKeys->delete('{id}'),
            'DELETE /real_time/{id}' =>
                fn (WowzaApiClient $c) => $c->realTimeStreams->delete('{id}'),
            'DELETE /schedules/{id}' =>
                fn (WowzaApiClient $c) => $c->schedules->delete('{id}'),
            'DELETE /stream_sources/wowza/{id}' =>
                fn (WowzaApiClient $c) => $c->wowzaStreamSources->delete('{id}'),
            'DELETE /stream_targets/custom/{id}' =>
                fn (WowzaApiClient $c) => $c->customStreamTargets->delete('{id}'),
            'DELETE /stream_targets/wowza_cdn/{id}' =>
                fn (WowzaApiClient $c) => $c->wowzaCdnStreamTargets->delete('{id}'),
            'DELETE /stream_targets/{stream_target_id}/properties/{id}' =>
                fn (WowzaApiClient $c) => $c->streamTargetProperties->delete('{stream_target_id}', '{id}'),
            'DELETE /transcoders/{id}' =>
                fn (WowzaApiClient $c) => $c->transcoders->delete('{id}'),
            'DELETE /transcoders/{transcoder_id}/outputs/{id}' =>
                fn (WowzaApiClient $c) => $c->transcoderOutputs->delete('{transcoder_id}', '{id}'),
            'DELETE /transcoders/{transcoder_id}/outputs/{output_id}/output_stream_targets/{stream_target_id}' =>
                fn (WowzaApiClient $c) => $c->outputStreamTargets->delete('{transcoder_id}', '{output_id}', '{stream_target_id}'),
            'DELETE /transcoders/{transcoder_id}/properties/{id}' =>
                fn (WowzaApiClient $c) => $c->transcoderProperties->delete('{transcoder_id}', '{id}'),
            'DELETE /videos/{id}' =>
                fn (WowzaApiClient $c) => $c->videos->delete('{id}'),
            'GET /analytics/engagement/vod_streams/{id}' =>
                fn (WowzaApiClient $c) => $c->engagementAnalytics->vodStream('{id}'),
            'GET /analytics/ingest/live_streams/{id}' =>
                fn (WowzaApiClient $c) => $c->ingestAnalytics->liveStream('{id}'),
            'GET /analytics/popularity/live_streams/{id}' =>
                fn (WowzaApiClient $c) => $c->popularityAnalytics->liveStream('{id}'),
            'GET /analytics/popularity/vod_streams/{id}' =>
                fn (WowzaApiClient $c) => $c->popularityAnalytics->vodStream('{id}'),
            'GET /analytics/qoe/error_density/account' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->errorDensityAccount(),
            'GET /analytics/qoe/error_density/media/{id}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->errorDensityMedia('{id}'),
            'GET /analytics/qoe/error_free_sessions/account' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->errorFreeSessionsAccount(),
            'GET /analytics/qoe/error_free_sessions/media/{id}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->errorFreeSessionsMedia('{id}'),
            'GET /analytics/qoe/errors/detail/media/{error_code}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->errorMediaDetail('{error_code}'),
            'GET /analytics/qoe/errors/detail/message/{error_code}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->errorMessageDetail('{error_code}'),
            'GET /analytics/qoe/errors/detail/resources/{error_code}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->errorResourcesDetail('{error_code}'),
            'GET /analytics/qoe/errors/drilldown' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->errorDrilldown(),
            'GET /analytics/qoe/errors/drilldown_trend/{error_code}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->errorDrilldownTrend('{error_code}'),
            'GET /analytics/qoe/rebuffer_count/account' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->rebufferCountAccount(),
            'GET /analytics/qoe/rebuffer_count/drilldown' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->rebufferCountDrilldown(),
            'GET /analytics/qoe/rebuffer_count/drilldown_trend/{ids}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->rebufferCountDrilldownTrend('{ids}'),
            'GET /analytics/qoe/rebuffer_count/media/{id}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->rebufferCountMedia('{id}'),
            'GET /analytics/qoe/rebuffer_time/account' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->rebufferTimeAccount(),
            'GET /analytics/qoe/rebuffer_time/drilldown' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->rebufferTimeDrilldown(),
            'GET /analytics/qoe/rebuffer_time/drilldown_trend/{ids}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->rebufferTimeDrilldownTrend('{ids}'),
            'GET /analytics/qoe/rebuffer_time/media/{id}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->rebufferTimeMedia('{id}'),
            'GET /analytics/qoe/video_start_time/account' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->videoStartTimeAccount(),
            'GET /analytics/qoe/video_start_time/drilldown' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->videoStartTimeDrilldown(),
            'GET /analytics/qoe/video_start_time/drilldown_trend/{ids}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->videoStartTimeDrilldownTrend('{ids}'),
            'GET /analytics/qoe/video_start_time/media/{id}' =>
                fn (WowzaApiClient $c) => $c->qualityOfExperienceAnalytics->videoStartTimeMedia('{id}'),
            'GET /analytics/viewers/account' =>
                fn (WowzaApiClient $c) => $c->viewersAnalytics->account(),
            'GET /analytics/viewers/account/total' =>
                fn (WowzaApiClient $c) => $c->viewersAnalytics->accountTotal(),
            'GET /analytics/viewers/live_streams' =>
                fn (WowzaApiClient $c) => $c->viewersAnalytics->liveStreams(),
            'GET /analytics/viewers/live_streams/{id}' =>
                fn (WowzaApiClient $c) => $c->viewersAnalytics->liveStream('{id}'),
            'GET /analytics/viewers/live_streams/{id}/total' =>
                fn (WowzaApiClient $c) => $c->viewersAnalytics->liveStreamTotal('{id}'),
            'GET /analytics/viewers/stream_targets/{id}' =>
                fn (WowzaApiClient $c) => $c->viewersAnalytics->streamTarget('{id}'),
            'GET /analytics/viewers/stream_targets/{id}/total' =>
                fn (WowzaApiClient $c) => $c->viewersAnalytics->streamTargetTotal('{id}'),
            'GET /analytics/viewers/vod_streams' =>
                fn (WowzaApiClient $c) => $c->viewersAnalytics->vodStreams(),
            'GET /analytics/viewers/vod_streams/{id}' =>
                fn (WowzaApiClient $c) => $c->viewersAnalytics->vodStream('{id}'),
            'GET /analytics/viewers/vod_streams/{id}/total' =>
                fn (WowzaApiClient $c) => $c->viewersAnalytics->vodStreamTotal('{id}'),
            'GET /categories' =>
                fn (WowzaApiClient $c) => $c->categories->list(),
            'GET /categories/{id}' =>
                fn (WowzaApiClient $c) => $c->categories->get('{id}'),
            'GET /live_streams' =>
                fn (WowzaApiClient $c) => $c->liveStreams->list(),
            'GET /live_streams/{id}' =>
                fn (WowzaApiClient $c) => $c->liveStreams->get('{id}'),
            'GET /live_streams/{id}/state' =>
                fn (WowzaApiClient $c) => $c->liveStreams->state('{id}'),
            'GET /live_streams/{id}/thumbnail_url' =>
                fn (WowzaApiClient $c) => $c->liveStreams->thumbnailUrl('{id}'),
            'GET /playback_tokens/keys' =>
                fn (WowzaApiClient $c) => $c->playbackTokenKeys->list(),
            'GET /real_time' =>
                fn (WowzaApiClient $c) => $c->realTimeStreams->list(),
            'GET /real_time/{id}' =>
                fn (WowzaApiClient $c) => $c->realTimeStreams->get('{id}'),
            'GET /real_time/{id}/state' =>
                fn (WowzaApiClient $c) => $c->realTimeStreams->state('{id}'),
            'GET /schedules' =>
                fn (WowzaApiClient $c) => $c->schedules->list(),
            'GET /schedules/{id}' =>
                fn (WowzaApiClient $c) => $c->schedules->get('{id}'),
            'GET /schedules/{id}/state' =>
                fn (WowzaApiClient $c) => $c->schedules->state('{id}'),
            'GET /stream_sources' =>
                fn (WowzaApiClient $c) => $c->streamSources->list(),
            'GET /stream_sources/wowza/{id}' =>
                fn (WowzaApiClient $c) => $c->wowzaStreamSources->get('{id}'),
            'GET /stream_targets' =>
                fn (WowzaApiClient $c) => $c->streamTargets->list(),
            'GET /stream_targets/custom' =>
                fn (WowzaApiClient $c) => $c->customStreamTargets->list(),
            'GET /stream_targets/custom/{id}' =>
                fn (WowzaApiClient $c) => $c->customStreamTargets->get('{id}'),
            'GET /stream_targets/wowza_cdn' =>
                fn (WowzaApiClient $c) => $c->wowzaCdnStreamTargets->list(),
            'GET /stream_targets/wowza_cdn/{id}' =>
                fn (WowzaApiClient $c) => $c->wowzaCdnStreamTargets->get('{id}'),
            'GET /stream_targets/{id}' =>
                fn (WowzaApiClient $c) => $c->streamTargets->get('{id}'),
            'GET /stream_targets/{stream_target_id}/properties' =>
                fn (WowzaApiClient $c) => $c->streamTargetProperties->list('{stream_target_id}'),
            'GET /stream_targets/{stream_target_id}/properties/{id}' =>
                fn (WowzaApiClient $c) => $c->streamTargetProperties->get('{stream_target_id}', '{id}'),
            'GET /transcoders' =>
                fn (WowzaApiClient $c) => $c->transcoders->list(),
            'GET /transcoders/{id}' =>
                fn (WowzaApiClient $c) => $c->transcoders->get('{id}'),
            'GET /transcoders/{id}/state' =>
                fn (WowzaApiClient $c) => $c->transcoders->state('{id}'),
            'GET /transcoders/{id}/thumbnail_url' =>
                fn (WowzaApiClient $c) => $c->transcoders->thumbnailUrl('{id}'),
            'GET /transcoders/{transcoder_id}/outputs' =>
                fn (WowzaApiClient $c) => $c->transcoderOutputs->list('{transcoder_id}'),
            'GET /transcoders/{transcoder_id}/outputs/{id}' =>
                fn (WowzaApiClient $c) => $c->transcoderOutputs->get('{transcoder_id}', '{id}'),
            'GET /transcoders/{transcoder_id}/outputs/{output_id}/output_stream_targets' =>
                fn (WowzaApiClient $c) => $c->outputStreamTargets->list('{transcoder_id}', '{output_id}'),
            'GET /transcoders/{transcoder_id}/outputs/{output_id}/output_stream_targets/{stream_target_id}' =>
                fn (WowzaApiClient $c) => $c->outputStreamTargets->get('{transcoder_id}', '{output_id}', '{stream_target_id}'),
            'GET /transcoders/{transcoder_id}/properties' =>
                fn (WowzaApiClient $c) => $c->transcoderProperties->list('{transcoder_id}'),
            'GET /transcoders/{transcoder_id}/properties/{id}' =>
                fn (WowzaApiClient $c) => $c->transcoderProperties->get('{transcoder_id}', '{id}'),
            'GET /transcoders/{id}/schedules' =>
                fn (WowzaApiClient $c) => $c->schedules->listByTranscoder('{id}'),
            'GET /transcoders/{transcoder_id}/uptimes' =>
                fn (WowzaApiClient $c) => $c->transcoderUptimes->list('{transcoder_id}'),
            'GET /transcoders/{transcoder_id}/uptimes/{id}' =>
                fn (WowzaApiClient $c) => $c->transcoderUptimes->get('{transcoder_id}', '{id}'),
            'GET /usage/account' =>
                fn (WowzaApiClient $c) => $c->usage->account(),
            'GET /usage/real_time_streams' =>
                fn (WowzaApiClient $c) => $c->usage->realTimeStreams(),
            'GET /usage/real_time_streams/summary' =>
                fn (WowzaApiClient $c) => $c->usage->realTimeStreamsSummary(),
            'GET /usage/real_time_streams/{id}' =>
                fn (WowzaApiClient $c) => $c->usage->realTimeStream('{id}'),
            'GET /usage/stream_targets' =>
                fn (WowzaApiClient $c) => $c->usage->streamTargets(),
            'GET /usage/stream_targets/summary' =>
                fn (WowzaApiClient $c) => $c->usage->streamTargetsSummary(),
            'GET /usage/stream_targets/{id}' =>
                fn (WowzaApiClient $c) => $c->usage->streamTarget('{id}'),
            'GET /usage/transcoders' =>
                fn (WowzaApiClient $c) => $c->usage->transcoders(),
            'GET /usage/transcoders/summary' =>
                fn (WowzaApiClient $c) => $c->usage->transcodersSummary(),
            'GET /usage/transcoders/{id}' =>
                fn (WowzaApiClient $c) => $c->usage->transcoder('{id}'),
            'GET /videos' =>
                fn (WowzaApiClient $c) => $c->videos->list(),
            'GET /videos/{id}' =>
                fn (WowzaApiClient $c) => $c->videos->get('{id}'),
            'PATCH /categories/{id}' =>
                fn (WowzaApiClient $c) => $c->categories->patch('{id}'),
            'PATCH /live_streams/{id}' =>
                fn (WowzaApiClient $c) => $c->liveStreams->patch('{id}'),
            'PATCH /real_time/{id}' =>
                fn (WowzaApiClient $c) => $c->realTimeStreams->patch('{id}'),
            'PATCH /schedules/{id}' =>
                fn (WowzaApiClient $c) => $c->schedules->patch('{id}'),
            'PATCH /stream_sources/wowza/{id}' =>
                fn (WowzaApiClient $c) => $c->wowzaStreamSources->patch('{id}'),
            'PATCH /stream_targets/custom/{id}' =>
                fn (WowzaApiClient $c) => $c->customStreamTargets->patch('{id}'),
            'PATCH /stream_targets/wowza_cdn/{id}' =>
                fn (WowzaApiClient $c) => $c->wowzaCdnStreamTargets->patch('{id}'),
            'PATCH /transcoders/{id}' =>
                fn (WowzaApiClient $c) => $c->transcoders->patch('{id}'),
            'PATCH /transcoders/{transcoder_id}/outputs/{id}' =>
                fn (WowzaApiClient $c) => $c->transcoderOutputs->patch('{transcoder_id}', '{id}'),
            'PATCH /transcoders/{transcoder_id}/outputs/{output_id}/output_stream_targets/{stream_target_id}' =>
                fn (WowzaApiClient $c) => $c->outputStreamTargets->patch('{transcoder_id}', '{output_id}', '{stream_target_id}'),
            'PATCH /videos/{id}' =>
                fn (WowzaApiClient $c) => $c->videos->patch('{id}'),
            'POST /categories' =>
                fn (WowzaApiClient $c) => $c->categories->create(),
            'POST /clipping' =>
                fn (WowzaApiClient $c) => $c->videos->clip([]),
            'POST /live_streams' =>
                fn (WowzaApiClient $c) => $c->liveStreams->create(),
            'POST /playback_tokens' =>
                fn (WowzaApiClient $c) => $c->playbackTokenKeys->token('key', 1),
            'POST /playback_tokens/keys' =>
                fn (WowzaApiClient $c) => $c->playbackTokenKeys->create(),
            'POST /real_time' =>
                fn (WowzaApiClient $c) => $c->realTimeStreams->create(),
            'POST /schedules' =>
                fn (WowzaApiClient $c) => $c->schedules->create(),
            'POST /stream_sources/wowza' =>
                fn (WowzaApiClient $c) => $c->wowzaStreamSources->create(),
            'POST /stream_targets/{stream_target_id}/properties' =>
                fn (WowzaApiClient $c) => $c->streamTargetProperties->create('{stream_target_id}', 'section', 'key', 'value'),
            'POST /stream_targets/custom' =>
                fn (WowzaApiClient $c) => $c->customStreamTargets->create(),
            'POST /stream_targets/wowza_cdn' =>
                fn (WowzaApiClient $c) => $c->wowzaCdnStreamTargets->create(),
            'POST /transcoders' =>
                fn (WowzaApiClient $c) => $c->transcoders->create(),
            'POST /transcoders/{transcoder_id}/properties' =>
                fn (WowzaApiClient $c) => $c->transcoderProperties->create('{transcoder_id}', 'section', 'key', 'value'),
            'POST /transcoders/{transcoder_id}/outputs' =>
                fn (WowzaApiClient $c) => $c->transcoderOutputs->create('{transcoder_id}'),
            'POST /transcoders/{transcoder_id}/outputs/{output_id}/output_stream_targets' =>
                fn (WowzaApiClient $c) => $c->outputStreamTargets->create('{transcoder_id}', '{output_id}'),
            'POST /videos' =>
                fn (WowzaApiClient $c) => $c->videos->create(),
            'PUT /live_streams/{id}/regenerate_connection_code' =>
                fn (WowzaApiClient $c) => $c->liveStreams->regenerateConnectionCode('{id}'),
            'PUT /live_streams/{id}/reset' =>
                fn (WowzaApiClient $c) => $c->liveStreams->reset('{id}'),
            'PUT /live_streams/{id}/start' =>
                fn (WowzaApiClient $c) => $c->liveStreams->start('{id}'),
            'PUT /live_streams/{id}/stop' =>
                fn (WowzaApiClient $c) => $c->liveStreams->stop('{id}'),
            'PUT /real_time/{id}/stop' =>
                fn (WowzaApiClient $c) => $c->realTimeStreams->stop('{id}'),
            'PUT /schedules/{id}/disable' =>
                fn (WowzaApiClient $c) => $c->schedules->disable('{id}'),
            'PUT /schedules/{id}/enable' =>
                fn (WowzaApiClient $c) => $c->schedules->enable('{id}'),
            'PUT /stream_targets/{id}/regenerate_connection_code' =>
                fn (WowzaApiClient $c) => $c->streamTargets->regenerateConnectionCode('{id}'),
            'PUT /transcoders/{id}/disable_all_stream_targets' =>
                fn (WowzaApiClient $c) => $c->transcoders->disableAllStreamTargets('{id}'),
            'PUT /transcoders/{id}/enable_all_stream_targets' =>
                fn (WowzaApiClient $c) => $c->transcoders->enableAllStreamTargets('{id}'),
            'PUT /transcoders/{id}/reset' =>
                fn (WowzaApiClient $c) => $c->transcoders->reset('{id}'),
            'PUT /transcoders/{id}/start' =>
                fn (WowzaApiClient $c) => $c->transcoders->start('{id}'),
            'PUT /transcoders/{id}/start_recording' =>
                fn (WowzaApiClient $c) => $c->transcoders->startRecording('{id}'),
            'PUT /transcoders/{id}/stop' =>
                fn (WowzaApiClient $c) => $c->transcoders->stop('{id}'),
            'PUT /transcoders/{id}/stop_recording' =>
                fn (WowzaApiClient $c) => $c->transcoders->stopRecording('{id}'),
            'PUT /transcoders/{transcoder_id}/outputs/{output_id}/output_stream_targets/{stream_target_id}/disable' =>
                fn (WowzaApiClient $c) => $c->outputStreamTargets->disable('{transcoder_id}', '{output_id}', '{stream_target_id}'),
            'PUT /transcoders/{transcoder_id}/outputs/{output_id}/output_stream_targets/{stream_target_id}/enable' =>
                fn (WowzaApiClient $c) => $c->outputStreamTargets->enable('{transcoder_id}', '{output_id}', '{stream_target_id}'),
            'PUT /transcoders/{transcoder_id}/outputs/{output_id}/output_stream_targets/{stream_target_id}/restart' =>
                fn (WowzaApiClient $c) => $c->outputStreamTargets->restart('{transcoder_id}', '{output_id}', '{stream_target_id}'),
            'PUT /videos/{id}' =>
                fn (WowzaApiClient $c) => $c->videos->replace('{id}'),
        ];
        // phpcs:enable
    }
}
