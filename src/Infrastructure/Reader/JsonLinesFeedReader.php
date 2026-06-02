<?php

declare(strict_types=1);

namespace App\Infrastructure\Reader;

use App\Domain\Product\Feed\FeedReaderInterface;

final readonly class JsonLinesFeedReader implements FeedReaderInterface
{
    public function __construct(
        private JsonlFeedLineParser $lineParser,
    ) {
    }

    #[\Override]
    public function read(string $filePath): \Generator
    {
        $file = new \SplFileObject($filePath, 'rb');

        foreach ($file as $lineNumber => $line) {
            $line = trim($line);
            if ('' === $line) {
                continue;
            }

            yield $this->lineParser->parse($lineNumber + 1, $line);
        }
    }
}
