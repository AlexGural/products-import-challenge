<?php

declare(strict_types=1);

namespace App\Domain\Product\Feed;

interface FeedReaderInterface
{
    /**
     * @return \Generator<int, FeedRecord>
     */
    public function read(string $filePath): \Generator;
}
