<?php

namespace Eulerpool;

class ServerError extends EulerpoolException
{
    public function __construct(string $message = 'Internal server error.')
    {
        parent::__construct($message, 500, 'server_error');
    }
}
