<?php

namespace Eulerpool;

class EulerpoolException extends \RuntimeException
{
    public int $status;
    public string $errorCode;

    public function __construct(string $message, int $status = 0, string $code = 'api_error')
    {
        parent::__construct($message);
        $this->status = $status;
        $this->errorCode = $code;
    }
}

class AuthenticationError extends EulerpoolException
{
    public function __construct(string $message = 'Invalid or missing API key.')
    {
        parent::__construct($message, 401, 'authentication_error');
    }
}

class BadRequestError extends EulerpoolException
{
    public function __construct(string $message = 'Bad request.')
    {
        parent::__construct($message, 400, 'bad_request');
    }
}

class NotFoundError extends EulerpoolException
{
    public function __construct(string $message = 'The requested resource was not found.')
    {
        parent::__construct($message, 404, 'not_found');
    }
}

class RateLimitError extends EulerpoolException
{
    public function __construct(string $message = 'Rate limit exceeded.')
    {
        parent::__construct($message, 429, 'rate_limit_exceeded');
    }
}

class ServerError extends EulerpoolException
{
    public function __construct(string $message = 'Internal server error.')
    {
        parent::__construct($message, 500, 'server_error');
    }
}
