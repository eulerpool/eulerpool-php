<?php

namespace Eulerpool;

class NotFoundError extends EulerpoolException
{
    public function __construct(string $message = 'The requested resource was not found.')
    {
        parent::__construct($message, 404, 'not_found');
    }
}
