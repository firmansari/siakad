<?php

namespace App\Exceptions;

use Exception;

class HttpClientException extends Exception
{
    public function __construct($statusCode, $message = null)
    {
        $message = $message ?: "HTTP request failed with status code $statusCode";
        parent::__construct($message, $statusCode);
    }
}
