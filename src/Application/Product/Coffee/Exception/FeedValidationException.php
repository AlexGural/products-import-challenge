<?php

declare(strict_types=1);

namespace App\Application\Product\Coffee\Exception;

final class FeedValidationException extends \InvalidArgumentException
{
    public function __construct(string $violations)
    {
        parent::__construct($violations);
    }
}
