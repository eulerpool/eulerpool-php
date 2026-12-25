<?php

namespace Eulerpool;

class BadRequestError extends EulerpoolException
{
    public function __construct(string $message = 'Bad request.')
    {
        parent::__construct($message, 400, 'bad_request');
    }
}
