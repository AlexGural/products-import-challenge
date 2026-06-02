<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Dbal;

use App\Domain\Product\Model\ProductVariant;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Infrastructure\Persistence\Mapper\ProductPersistenceMapper;
use Doctrine\DBAL\Connection;

final readonly class DbalProductRepository implements ProductRepositoryInterface
{
    public function __construct(
        private Connection $connection,
        private ProductPersistenceMapper $mapper,
    ) {
    }

    #[\Override]
    public function saveBatch(array $variants): void
    {
        if ([] === $variants) {
            return;
        }

        $this->connection->transactional(function () use ($variants): void {
            $this->upsertRows($variants);
        });
    }

    /**
     * @param list<ProductVariant> $variants
     */
    private function upsertRows(array $variants): void
    {
        $timestamp = new \DateTimeImmutable();
        $columns = $this->mapper->getColumnNames();
        $params = [];
        $types = [];
        $valueGroups = [];

        foreach ($variants as $variant) {
            $row = $this->mapper->toInsertRow($variant, $timestamp);
            $rowPlaceholders = [];

            foreach ($columns as $column) {
                $rowPlaceholders[] = '?';
                $params[] = $row[$column];
                $types[] = $this->mapper->columnType($column);
            }

            $valueGroups[] = '(' . implode(', ', $rowPlaceholders) . ')';
        }

        $updateAssignments = array_map(
            static fn (string $column): string => sprintf('%s = excluded.%s', $column, $column),
            $this->mapper->getUpsertUpdateColumnNames(),
        );

        $sql = sprintf(
            'INSERT INTO products (%s) VALUES %s ON CONFLICT(sku_variant) DO UPDATE SET %s',
            implode(', ', $columns),
            implode(', ', $valueGroups),
            implode(', ', $updateAssignments),
        );

        $this->connection->executeStatement($sql, $params, $types);
    }
}
