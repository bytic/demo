<?php

declare(strict_types=1);

namespace App\Http;

use Symfony\Component\HttpFoundation\Response;

/**
 * Stops a controller and sends this response. The kernel still finishes the request as usual,
 * so the session is saved and the response listeners run.
 */
final class ResponseException extends \RuntimeException
{
    public function __construct(public readonly Response $response)
    {
        parent::__construct('A controller stopped with a response.');
    }
}
