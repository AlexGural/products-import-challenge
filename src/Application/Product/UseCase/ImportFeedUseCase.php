<?php

declare(strict_types=1);

namespace App\Application\Product\UseCase;

use App\Application\Product\Coffee\Exception\FeedValidationException;
use App\Application\Product\FeedTransformerRegistry;
use App\Application\Product\Import\ProductBatchBuffer;
use App\Domain\Product\Feed\FeedReaderInterface;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Serializer\Exception\NotNormalizableValueException;

final readonly class ImportFeedUseCase
{
    private const int BATCH_SIZE = 100;

    public function __construct(
        private FeedReaderInterface $feedReader,
        private FeedTransformerRegistry $transformerRegistry,
        private ProductRepositoryInterface $productRepository,
        private LoggerInterface $logger,
    ) {
    }

    public function execute(string $filePath): ImportResult
    {
        $batch = new ProductBatchBuffer();
        $processed = 0;
        $skipped = 0;
        $rowsSaved = 0;

        foreach ($this->feedReader->read($filePath) as $record) {
            if ($record->hasParseError()) {
                $this->logSkip($record->lineNumber(), $record->parseError() ?? 'Parsing error unknown reason');
                ++$skipped;

                continue;
            }

            $payload = $record->getPayload();

            $transformer = $this->transformerRegistry->resolve($payload);
            if (null === $transformer) {
                $this->logSkip($record->lineNumber(), 'No supported transformer');
                ++$skipped;

                continue;
            }

            try {
                $variants = $transformer->transform($payload);
            } catch (FeedValidationException | NotNormalizableValueException $exception) {
                $this->logSkip($record->lineNumber(), $exception->getMessage());
                ++$skipped;

                continue;
            }

            $batch->addVariants($variants);
            ++$processed;

            if ($batch->isFull(self::BATCH_SIZE)) {
                $rowsSaved += $this->flushBatch($batch);
            }
        }

        if (!$batch->isEmpty()) {
            $rowsSaved += $this->flushBatch($batch);
        }

        return new ImportResult($processed, $skipped, $rowsSaved);
    }

    private function flushBatch(ProductBatchBuffer $batch): int
    {
        $this->productRepository->saveBatch($batch->getVariants());
        $count = $batch->variantCount();
        $batch->clear();

        return $count;
    }

    private function logSkip(int $lineNumber, string $reason): void
    {
        $this->logger->warning('Skipped feed record', [
            'line' => $lineNumber,
            'reason' => $reason,
        ]);
    }
}
