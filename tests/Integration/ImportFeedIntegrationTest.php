<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Application\Product\UseCase\ImportFeedUseCase;
use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

final class ImportFeedIntegrationTest extends KernelTestCase
{
    private static bool $schemaReady = false;

    private string $fixturePath;

    protected function setUp(): void
    {
        self::bootKernel(['environment' => 'test']);

        $this->fixturePath = self::$kernel->getProjectDir() . '/tests/fixtures/integration_feed.jsonl';

        if (!self::$schemaReady) {
            $this->migrateSchema();
            self::$schemaReady = true;
        }

        /** @var Connection $connection */
        $connection = self::getContainer()->get(Connection::class);
        $connection->executeStatement('DELETE FROM products');
    }

    public function testInsertProductsToDatabase(): void
    {
        /** @var ImportFeedUseCase $useCase */
        $useCase = self::getContainer()->get(ImportFeedUseCase::class);

        $result = $useCase->execute($this->fixturePath);

        self::assertSame(2, $result->processed);
        self::assertSame(0, $result->skipped);
        self::assertSame(4, $result->rowsSaved);

        /** @var Connection $connection */
        $connection = self::getContainer()->get(Connection::class);

        self::assertSame(4, (int) $connection->fetchOne('SELECT COUNT(*) FROM products'));
        self::assertSame(3, (int) $connection->fetchOne(
            'SELECT COUNT(*) FROM products WHERE sku = ?',
            ['BEAN-0001'],
        ));
        self::assertSame('Edison Espresso', $connection->fetchOne(
            'SELECT name FROM products WHERE sku_variant = ?',
            ['BEAN-0001-250g-AER'],
        ));
        self::assertSame('Hyperdrive House Blend', $connection->fetchOne(
            'SELECT name FROM products WHERE sku_variant = ?',
            ['BEAN-0002-250g-TUR'],
        ));
    }


    private function migrateSchema(): void
    {
        $application = new Application(self::$kernel);
        $application->setAutoExit(false);
        $application->run(
            new ArrayInput([
                'command' => 'doctrine:migrations:migrate',
                '--no-interaction' => true,
            ]),
            new NullOutput(),
        );
    }
}
