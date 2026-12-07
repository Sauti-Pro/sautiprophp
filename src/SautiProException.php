<?php

namespace SautiPro;

/** The API said no, or could not be reached. $errorCode is the API's "status" (e.g. insufficient_balance). */
class SautiProException extends \RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $httpStatus = 0,
        public readonly ?string $errorCode = null,
        public readonly array $response = [],
    ) {
        parent::__construct($message, $httpStatus);
    }

    /** Seconds to wait before trying again, when the API says (rate limits, warm-up caps). */
    public function retryAfter(): ?int
    {
        return isset($this->response['retry_after']) ? (int) $this->response['retry_after'] : null;
    }
}
