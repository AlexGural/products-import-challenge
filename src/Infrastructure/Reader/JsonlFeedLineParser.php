<?php

declare(strict_types=1);

namespace App\Infrastructure\Reader;

use App\Domain\Product\Feed\FeedRecord;

final class JsonlFeedLineParser
{
    public function parse(int $lineNumber, string $line): FeedRecord
    {
        $payload = json_decode($line, true);

        if (JSON_ERROR_NONE !== json_last_error()) {
            return FeedRecord::parseFailure(
                $lineNumber,
                sprintf('Invalid json: %s', json_last_error_msg()),
            );
        }

        if (!is_array($payload)) {
            return FeedRecord::parseFailure($lineNumber, 'Feed record must be a json object');
        }

        return FeedRecord::success($lineNumber, $payload);
    }
}
