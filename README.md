# Wowza Video API client for PHP

[![Build status](https://github.com/JC-IT/wowza-api-php/actions/workflows/ci.yaml/badge.svg?branch=2.x)](https://github.com/JC-IT/wowza-api-php/actions/workflows/ci.yaml?query=branch%3A2.x)
[![Code coverage](https://img.shields.io/endpoint?url=https%3A%2F%2Fraw.githubusercontent.com%2FJC-IT%2Fwowza-api-php%2Fbadges%2Fcoverage.json)](https://github.com/JC-IT/wowza-api-php/actions/workflows/ci.yaml?query=branch%3A2.x)
[![Latest version](https://img.shields.io/packagist/v/jc-it/wowza-api-php)](https://packagist.org/packages/jc-it/wowza-api-php)
[![PHP version](https://img.shields.io/packagist/dependency-v/jc-it/wowza-api-php/php)](https://packagist.org/packages/jc-it/wowza-api-php)
[![License](https://img.shields.io/packagist/l/jc-it/wowza-api-php)](LICENSE)

Client for the [Wowza Video REST API](https://developer.wowza.com/docs/wowza-video/api/video/openapi) 2.0. This is an unofficial package, it is not made or supported by Wowza.

| Package | API  | For accounts on |
|---------|------|-----------------|
| 2.x     | 2.0  | the current interface, app.wowza.com |
| 1.x     | 1.11 | the legacy interface, video.wowza.com |

## Installation

```bash
composer require jc-it/wowza-api-php
```

## Usage

Create a [JSON web token](https://developer.wowza.com/docs/wowza-video/about-the-rest-api/authentication) in Wowza Video and use it as the access token:

```php
use JCIT\wowza\types\liveStream\BroadcastLocation;
use JCIT\wowza\types\liveStream\Encoder;
use JCIT\wowza\WowzaApiClient;

$client = (new WowzaApiClient())->setAccessToken($token);

$liveStream = $client->liveStreams->create([
    'name' => 'My live stream',
    'broadcast_location' => BroadcastLocation::EU_BELGIUM,
    'encoder' => Encoder::OTHER_RTMP,
]);
$client->liveStreams->start($liveStream->id);

echo $client->liveStreams->state($liveStream->id)->state; // starting
echo $liveStream->hls_playback_url;
```

The data and the properties of the results have the names of the API, look at its documentation for their meaning. A property is `null` when it is not in the response: `start()` for example only returns the `state`. `getRawData()` returns the response as is.

### Endpoints

| Property of the client | Methods |
|------------------------|---------|
| `categories` | `create`, `delete`, `get`, `list`, `patch` |
| `liveStreams` | `create`, `delete`, `get`, `list`, `patch`, `regenerateConnectionCode`, `reset`, `start`, `state`, `stop`, `thumbnailUrl` |
| `playbackTokenKeys` | `create`, `delete`, `list`, `token` |
| `realTimeStreams` | `create`, `delete`, `get`, `list`, `patch`, `state`, `stop` |
| `schedules` | `create`, `delete`, `disable`, `enable`, `get`, `list`, `listByTranscoder`, `patch`, `state` |
| `streamSources` | `list` |
| `wowzaStreamSources` | `create`, `delete`, `get`, `patch` |
| `streamTargets` | `get`, `list`, `regenerateConnectionCode` |
| `customStreamTargets`, `wowzaCdnStreamTargets` | `create`, `delete`, `get`, `list`, `patch` |
| `streamTargetProperties`, `transcoderProperties` | `create`, `delete`, `get`, `list` |
| `transcoders` | `create`, `delete`, `disableAllStreamTargets`, `enableAllStreamTargets`, `get`, `list`, `patch`, `reset`, `start`, `startRecording`, `state`, `stop`, `stopRecording`, `thumbnailUrl` |
| `transcoderOutputs` | `create`, `delete`, `get`, `list`, `patch` |
| `outputStreamTargets` | `create`, `delete`, `disable`, `enable`, `get`, `list`, `patch`, `restart` |
| `transcoderUptimes` | `get`, `list` |
| `videos` | `clip`, `create`, `delete`, `get`, `list`, `patch`, `replace` |
| `engagementAnalytics`, `ingestAnalytics`, `popularityAnalytics`, `qualityOfExperienceAnalytics`, `viewersAnalytics`, `usage` | One method per report |

Endpoints that are deprecated by Wowza are not supported: `assets`, `players`, `recordings`, `vod_streams` and the usage of storage and VOD streams. Use `performHttpCall()` for these and other calls that are not supported.

### Lists

A list contains one page. `all()` also requests the next pages:

```php
$parameters = ['filter' => [['field' => 'state', 'eq' => 'started']]];

foreach ($client->liveStreams->list(perPage: 100, parameters: $parameters)->all() as $liveStream) {
    echo $liveStream->name;
}
```

### Errors

Every call throws a `JCIT\wowza\exceptions\ApiException` when it fails, also when Wowza could not be reached:

```php
try {
    $client->liveStreams->get('abc');
} catch (ApiException $e) {
    $e->getCode(); // HTTP status: 404
    $e->getErrorCode(); // ERR-404-RecordNotFound
    $e->getResponse(); // null when there was no response
}
```

### Token authentication

For stream targets with `token_auth_enabled`, `FastlyAuthToken` creates the token for the playback URL:

```php
use JCIT\wowza\FastlyAuthToken;

$token = (new FastlyAuthToken($streamTarget->token_auth_shared_secret))
    ->setStreamId($streamId)
    ->setEndTime(time() + 3600)
    ->generateToken();
$url = $liveStream->hls_playback_url . '?' . $token;
```

For videos with the token behavior `ADVANCED_TOKEN`, use `$client->playbackTokenKeys->token($keyId, time() + 3600)`.

### Own HTTP client

The constructor accepts a Guzzle client, for example to add logging or to use another timeout than 30 seconds:

```php
$client = new WowzaApiClient(new \GuzzleHttp\Client(['timeout' => 5]));
```

## Upgrading from 1.x

Your account must use the current interface of Wowza Video. Also read the [migration guide](https://developer.wowza.com/docs/wowza-video/about-the-rest-api/lifecycle/migration-guide) of Wowza.

- `$client->fastlyStreamTargets` is now `$client->wowzaCdnStreamTargets`, `FastlyStreamTarget` is now `WowzaCdnStreamTarget`
- `$liveStream->player->hls_playback_url` is now `$liveStream->hls_playback_url`
- `regenerateConnectionCode()` of a stream target is now in `$client->streamTargets`
- `delete()` does not return anything
- Properties that are not in the response are `null`, instead of uninitialized
- The collection classes per resource are replaced by `Collection`
- `BroadcastLocation::US_EAST_VERGINIA` is now `US_EAST_VIRGINIA`
- `ApiException::getField()` is removed, `getErrorCode()` is added
- `$apiVersion`, `$sandbox` and `API_SANDBOX_ENDPOINT` are removed

## Development

```bash
composer test
composer analyse
composer lint
```

The tests compare the package with the OpenAPI specification of Wowza. Run `composer update-spec` to get the latest one, after that the tests fail for everything that is missing.

## Credits
- [Joey Claessen](https://github.com/joester89)
