<?php

namespace Eulerpool;

class RateLimitError extends EulerpoolException
{
    public function __construct(string $message = 'Rate limit exceeded.')
    {
        parent::__construct($message, 429, 'rate_limit_exceeded');
    }
}
