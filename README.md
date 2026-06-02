# products-import

Imports a nested coffee JSONL feed, flattens each variant, and upserts into SQLite.

## Quick start

```bash
make up
make composer install
make migrate
make console app:import data/coffee_feed.jsonl
```
Or via docker compose:

```bash
docker compose up -d --build
docker compose exec products-import composer install
docker compose exec products-import php bin/console do:mi:mi --no-interaction
docker compose exec products-import php bin/console app:import data/coffee_feed.jsonl
```

Verify:

```bash
docker compose exec products-import php bin/console dbal:run-sql "SELECT COUNT(*) FROM products"
```

## Design choices

**Onion architecture.** The project is organised in concentric layers: `Presentation` -> `Application` -> `Domain` <-
`Infrastructure`,
with dependencies pointing inward. The domain exposes ports (`FeedReaderInterface`, `FeedTransformerInterface`,
`ProductRepositoryInterface`);
infrastructure provides adapters (JSONL reader, DBAL repository).

I chose this architecture because, in my view, it strikes a good balance between decoupling the import logic and
implementation complexity, while still providing a clear foundation for future extension.

**Destination.** SQLite, one flat `products` table. Idempotent upsert on `sku_variant` (`ON CONFLICT` — updates row data
and `updated_at`, keeps `id` and `created_at`).

**In scope for the time-box.** Streaming JSONL, Symfony Validator on the coffee shape, batch flush (100 parent records),
skip and log bad lines.

| Decision                      | Why                                                                                                                                                                |
|-------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| `ProductVariant` in Domain    | One flattened row per feed variant; SQL mapping stays in Infrastructure.                                                                                           |
| `Application/Product/Coffee/` | Coffee feed import logic: `CoffeeFeedTransformer` validates nested JSON and flattens each variant into `ProductVariant`. Other product `FeedTransformerInterface`. |
| DBAL bulk upsert              | Hot path without EntityManager.                                                                                                                                    |
| `JsonLinesFeedReader`         | Line-by-line via `SplFileObject`; bounded memory on large files.                                                                                                   |

## Possible extensions

- Integration test for `DbalProductRepository` (upsert, second import).
- Configurable batch size; checkpoint/resume only if large files and failures become a requirement.
- Another database via `ProductRepositoryInterface` if deployment needs it.

## AI disclosure

I used **Cursor** for:

- Forming the entity, DTOs validation based on the raw JSON.
- Mapping DB fields for the flat SQLite schema.
- Accelerating test writing (scaffolding PHPUnit test cases).
- Speeding up debugging and troubleshooting.

## Development

```bash
make test
make psalm
make cs-fix
```
