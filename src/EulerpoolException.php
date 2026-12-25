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
