<?php

declare(strict_types=1);

namespace JCIT\wowza\exceptions;

use Psr\Http\Message\ResponseInterface;
use stdClass;
use Throwable;

class ApiException extends \Exception
{
    /**
     * @param string|null $errorCode code of Wowza, for example ERR-404-RecordNotFound
     */
    final public function __construct(
        string $message = '',
        int $code = 0,
        private readonly ?string $errorCode = null,
        private readonly ?ResponseInterface $response = null,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Not every response is created by the API itself, for example a proxy can return HTML
     */
    public static function createFromResponse(ResponseInterface $response): self
    {
        $status = $response->getStatusCode();
        $data = json_decode((string) $response->getBody());
        $error = $data instanceof stdClass && ($data->meta ?? null) instanceof stdClass ? $data->meta : $data;

        $title = self::getString($error, 'title') ?? $response->getReasonPhrase();
        $message = self::getString($error, 'message') ?? self::getString($error, 'description');

        return new self(
            "Error executing API call ({$status}: {$title})" . ($message === null ? '' : ": {$message}"),
            $status,
            self::getString($error, 'code'),
            $response
        );
    }

    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    public function getResponse(): ?ResponseInterface
    {
        return $this->response;
    }

    private static function getString(mixed $data, string $property): ?string
    {
        $value = $data instanceof stdClass ? ($data->{$property} ?? null) : null;

        return is_scalar($value) && $value !== '' ? (string) $value : null;
    }

    public function hasResponse(): bool
    {
        return $this->response !== null;
    }
}
