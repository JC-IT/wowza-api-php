<?php

declare(strict_types=1);

namespace JCIT\wowza\exceptions;

use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Throwable;

class ApiException extends \Exception
{
    public function __construct(
        $message = "",
        $code = 0,
        protected $field = null,
        protected ResponseInterface|null $response = null,
        Throwable $previous = null
    )
    {
        if (!empty($field)) {
            $this->field = (string)$field;
            $message .= ". Field: {$this->field}";
        }

        if (!empty($this->response)) {
            $object = static::parseResponseBody($this->response);

            if(isset($object->_links)) {
                foreach ($object->_links as $key => $value) {
                    $this->links[$key] = $value;
                }
            }
        }

        parent::__construct($message, $code, $previous);
    }

    public static function createFromGuzzleException(RequestException $guzzleException, Throwable $previous = null): ApiException
    {
        // Not all Guzzle Exceptions implement hasResponse() / getResponse()
        if(method_exists($guzzleException, 'hasResponse') && method_exists($guzzleException, 'getResponse')) {
            if($guzzleException->hasResponse()) {
                return static::createFromResponse($guzzleException->getResponse());
            }
        }

        return new static($guzzleException->getMessage(), $guzzleException->getCode(), null, $previous);
    }

    public static function createFromResponse(ResponseInterface $response, Throwable $previous = null): ApiException
    {
        $object = static::parseResponseBody($response);

        $field = null;
        if (!empty($object->field)) {
            $field = $object->field;
        }

        return new static(
            "Error executing API call ({$object->status}: {$object->title}): {$object->message}",
            $response->getStatusCode(),
            $field,
            $response,
            $previous
        );
    }

    public function getField(): string|null
    {
        return $this->field;
    }

    public function getResponse(): ?ResponseInterface
    {
        return $this->response;
    }

    public function hasResponse(): bool
    {
        return $this->response !== null;
    }

    protected static function parseResponseBody(ResponseInterface $response): mixed
    {
        $body = (string) $response->getBody();

        $object = @json_decode($body);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new static("Unable to decode Wowza response: '{$body}'.");
        }

        if (!property_exists($object, 'meta')) {
            throw new static($object->message);
        }

        return $object->meta;
    }
}
