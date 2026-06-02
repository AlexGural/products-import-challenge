<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Product\UseCase;

use App\Application\Product\Coffee\CoffeeFeedTransformer;
use App\Application\Product\FeedTransformerRegistry;
use App\Application\Product\UseCase\ImportFeedUseCase;
use App\Domain\Product\Feed\FeedReaderInterface;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Infrastructure\Reader\JsonlFeedLineParser;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Psr\Log\NullLogger;

final class ImportFeedUseCaseTest extends KernelTestCase
{
    public function testSkipsInvalidJson(): void
    {
        $useCase = $this->createUseCase(['{not json']);

        $result = $useCase->execute('php://memory');

        self::assertSame(0, $result->processed);
        self::assertSame(1, $result->skipped);
    }

    public function testSkipsScalarJsonValue(): void
    {
        $useCase = $this->createUseCase(['"hello"']);

        $result = $useCase->execute('php://memory');

        self::assertSame(0, $result->processed);
        self::assertSame(1, $result->skipped);
    }

    public function testSkipsUnsupportedPayload(): void
    {
        $json = json_encode(['sku' => 'some', 'name' => 'some'], JSON_THROW_ON_ERROR);

        $useCase = $this->createUseCase([$json]);
        $result = $useCase->execute('php://memory');

        self::assertSame(0, $result->processed);
        self::assertSame(1, $result->skipped);
    }

    public function testSkipsFeedRecordWithInvalidPayload(): void
    {
        $json = json_encode([
            'sku' => 'BEAN-0001',
            'name' => 'Broken Coffee',
            'in_stock' => true,
            'variants' => ['bad-variant'],
        ], JSON_THROW_ON_ERROR);

        $useCase = $this->createUseCase([$json]);
        $result = $useCase->execute('php://memory');

        self::assertSame(0, $result->processed);
        self::assertSame(1, $result->skipped);
    }

    public function testProcessesValidCoffeeFeedLine(): void
    {
        $json = json_encode([
            'sku' => 'BEAN-0001',
            'name' => 'Test Coffee',
            'in_stock' => true,
            'variants' => [
                [
                    'size' => '250g',
                    'grind' => 'filter',
                    'price_eur' => 10.5,
                    'stock' => 5,
                    'sku_variant' => 'BEAN-0001-250g-FIL',
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        $saved = [];
        $repository = $this->createStub(ProductRepositoryInterface::class);
        $repository->method('saveBatch')->willReturnCallback(static function (array $variants) use (&$saved): void {
            $saved = $variants;
        });

        $useCase = $this->createUseCase([$json], $repository);
        $result = $useCase->execute('php://memory');

        self::assertSame(1, $result->processed);
        self::assertSame(0, $result->skipped);
        self::assertSame(1, $result->rowsSaved);
        self::assertCount(1, $saved);
        self::assertSame('BEAN-0001-250g-FIL', $saved[0]->skuVariant);
    }

    /**
     * @param list<string> $lines
     */
    private function createUseCase(array $lines, ?ProductRepositoryInterface $repository = null): ImportFeedUseCase
    {
        self::bootKernel();
        $container = static::getContainer();

        $parser = new JsonlFeedLineParser();
        $reader = new class($lines, $parser) implements FeedReaderInterface {
            /** @param list<string> $lines */
            public function __construct(
                private array $lines,
                private JsonlFeedLineParser $parser,
            ) {
            }

            public function read(string $filePath): \Generator
            {
                foreach ($this->lines as $index => $line) {
                    yield $this->parser->parse($index + 1, $line);
                }
            }
        };

        $transformer = new CoffeeFeedTransformer(
            $container->get(SerializerInterface::class),
            $container->get(ValidatorInterface::class),
        );
        $registry = new FeedTransformerRegistry([$transformer]);
        $repository ??= $this->createStub(ProductRepositoryInterface::class);

        return new ImportFeedUseCase($reader, $registry, $repository, new NullLogger());
    }
}
