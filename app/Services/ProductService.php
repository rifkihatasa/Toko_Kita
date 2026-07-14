<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Class ProductService
 * @package App\Services
 *
 * Manages the lifecycle of products, their variants, and stock mutation records.
 */
class ProductService
{
    /**
     * Create a new product along with variants and initial stock mutation.
     *
     * @param array $data Input data for product attributes.
     * @param \Illuminate\Http\UploadedFile|null $imageFile Uploaded product image.
     * @return Product The newly created Product model.
     * @throws \Throwable If database creation fails.
     */
    public function createProduct(array $data, $imageFile = null): Product
    {
        return DB::transaction(function () use ($data, $imageFile) {
            $imagePath = null;
            if ($imageFile) {
                $imagePath = $imageFile->store('products', 'public');
            }

            // Clean product name to generate a clean, unique SKU prefix
            $skuBase = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', substr($data['name'], 0, 6)));
            $sku = $skuBase . '-' . strtoupper(Str::random(4)) . '-' . time();

            $product = Product::create([
                'store_id' => $data['store_id'],
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . time(),
                'sku' => $sku,
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'purchase_price' => $data['price'] * 0.70, // Standard 30% gross margin assumption if not provided
                'selling_price' => $data['price'],
                'stock' => $data['stock'],
                'discount' => $data['discount'] ?? 0,
                'image' => $imagePath
            ]);

            // Save child variants if provided in array format
            if (!empty($data['variant_names'])) {
                foreach ($data['variant_names'] as $index => $varName) {
                    if ($varName) {
                        ProductVariant::create([
                            'product_id' => $product->id,
                            'name' => $varName,
                            'additional_price' => $data['variant_prices'][$index] ?? 0,
                            'stock' => $data['variant_stocks'][$index] ?? 0
                        ]);
                    }
                }
            }

            // Document initial stock entry in mutation records
            if ($product->stock > 0) {
                $product->stockMutations()->create([
                    'type' => 'stok_masuk',
                    'quantity' => $product->stock,
                    'notes' => 'Stok awal saat pendaftaran produk'
                ]);
            }

            return $product;
        });
    }

    /**
     * Update an existing product, updating stocks, mutations, and variant attributes.
     *
     * @param Product $product The product model to update.
     * @param array $data Input data for product attributes.
     * @param \Illuminate\Http\UploadedFile|null $imageFile Uploaded product image.
     * @return Product The updated Product model.
     * @throws \Throwable If database update fails.
     */
    public function updateProduct(Product $product, array $data, $imageFile = null): Product
    {
        return DB::transaction(function () use ($product, $data, $imageFile) {
            $updateData = [
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'stock' => $data['stock'],
                'discount' => $data['discount'] ?? 0
            ];

            // If a new image is uploaded, remove the old one first to prevent storage leaks
            if ($imageFile) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $updateData['image'] = $imageFile->store('products', 'public');
            }

            // Track stock difference manually for mutation history
            $oldStock = $product->stock;
            $newStock = $data['stock'];
            if ($oldStock != $newStock) {
                $diff = $newStock - $oldStock;
                $product->stockMutations()->create([
                    'type' => $diff > 0 ? 'stok_masuk' : 'stok_penyesuaian',
                    'quantity' => abs($diff),
                    'notes' => 'Penyesuaian stok produk secara manual'
                ]);
            }

            $product->update($updateData);

            // Update details of pre-existing variants
            if (!empty($data['variant_ids'])) {
                foreach ($data['variant_ids'] as $index => $varId) {
                    $variant = ProductVariant::where('product_id', $product->id)->find($varId);
                    if ($variant) {
                        $variant->update([
                            'name' => $data['variant_names'][$index],
                            'additional_price' => $data['variant_prices'][$index] ?? 0,
                            'stock' => $data['variant_stocks'][$index] ?? 0
                        ]);
                    }
                }
            }

            // Create new variants added during editing
            if (!empty($data['new_variant_names'])) {
                foreach ($data['new_variant_names'] as $index => $varName) {
                    if ($varName) {
                        ProductVariant::create([
                            'product_id' => $product->id,
                            'name' => $varName,
                            'additional_price' => $data['new_variant_prices'][$index] ?? 0,
                            'stock' => $data['new_variant_stocks'][$index] ?? 0
                        ]);
                    }
                }
            }

            return $product;
        });
    }

    /**
     * Delete a product and its associated resources.
     *
     * @param Product $product The product to delete.
     * @return void
     * @throws \Throwable If database delete fails.
     */
    public function deleteProduct(Product $product): void
    {
        DB::transaction(function () use ($product) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->delete();
        });
    }

    /**
     * Delete a product variant.
     *
     * @param ProductVariant $variant The variant to delete.
     * @return void
     * @throws \Throwable If database delete fails.
     */
    public function deleteVariant(ProductVariant $variant): void
    {
        DB::transaction(function () use ($variant) {
            $variant->delete();
        });
    }
}
