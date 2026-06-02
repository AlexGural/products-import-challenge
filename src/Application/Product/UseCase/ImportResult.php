<?php

declare(strict_types=1);

namespace App\Application\Product\UseCase;

final readonly class ImportResult
{
    public function __construct(
        public int $processed,
        public int $skipped,
        public int $rowsSaved,
    ) {
    }
}
