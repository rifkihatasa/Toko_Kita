---
name: Laravel 10 Migration Skill
description: Core guidelines for creating Laravel 10 migration files, managing foreign keys, indices, and data types.
---

# Laravel 10 Migration Skill Guidelines

This skill defines the standards and best practices for creating Laravel 10 migrations in the TokoKita project.

## 1. Table Dependency Order
Migrations must be loaded in the order of their dependencies to prevent foreign key constraint errors during migration execution:
1. **Master/Parent Tables** (no dependencies):
   - `users`
   - `categories`
   - `couriers`
2. **First-Level Child Tables** (dependencies on level 1):
   - `stores` (references `users`)
3. **Second-Level Child Tables** (dependencies on stores/categories):
   - `store_categories` (references `stores`)
   - `products` (references `stores`, `categories`, `store_categories`)
4. **Dependency & Transaction Tables** (references products/stores/users):
   - `product_variants` (references `products`)
   - `vouchers` (references `stores`)
   - `stock_mutations` (references `products`)
   - `carts` (references `users`, `products`)
   - `orders` (references `users`, `stores`)
   - `order_items` (references `orders`, `products`)
   - `order_trackings` (references `orders`)
   - `order_returns` (references `orders`)
   - `payments` (references `orders`, `users`)
   - `reviews` (references `order_items`, `products`, `users`)
   - `sales_summaries` (references `stores`)

## 2. MySQL Data Types in Laravel
- Use `$table->id()` for standard auto-incrementing big integer primary keys.
- Use `$table->string('column_name', length)` for short texts (varchar, default 255).
- Use `$table->text('column_name')` for long descriptions/notes.
- Use `$table->decimal('column_name', 15, 2)` for money/financial columns (balances, prices, amounts) to avoid precision errors.
- Use `$table->integer('column_name')` for quantities, weights, and counts.
- Use `$table->boolean('column_name')` for status flags (e.g., `is_active`).
- Use `$table->timestamp('column_name')` or `$table->dateTime('column_name')` for dates and times.
- Use `$table->date('column_name')` for date-only columns (e.g., voucher duration).

## 3. Foreign Keys
- Define foreign keys using:
  ```php
  $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
  ```
- Ensure the referenced table is migrated *before* the current migration file.
- Explicitly define the appropriate delete action: `cascade` (delete children when parent is deleted) or `set null` (set foreign key to null, requires nullable column).

## 4. Indexing Strategy
To optimize database performance and speed up search/reporting queries, define indexes:
- **Primary Key**: Automatically indexed by `$table->id()`.
- **Unique**: Use `$table->unique('column')` or `$table->string('column')->unique()` for unique constraints (e.g., email, slug, SKU, invoice_number).
- **Foreign Keys**: Laravel automatically indexes fields defined using `constrained()`.
- **Search Filters & Queries**: Add an index to columns frequently used in WHERE, ORDER BY, or GROUP BY clauses:
  ```php
  $table->index('status'); // For order status filtering
  $table->index('is_active'); // For product active filtering
  ```
- **Composite Index**: When querying multiple columns together, define a composite index:
  ```php
  $table->index(['store_id', 'status']);
  $table->index(['product_id', 'type']);
  ```

## 5. Timestamps and SoftDeletes
- Always add `$table->timestamps()` for `created_at` and `updated_at`.
- Use `$table->softDeletes()` for tables requiring soft deletion (e.g., `products` to prevent breaking order histories).
