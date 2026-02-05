# Product Variants API Documentation

## Database Schema

### products table (updated)

```sql
- id (bigint) - Primary key
- title (string) - Product title
- slug (string) - URL slug (unique)
- sku (string) - Optional base product SKU (unique, nullable)
- description (text) - Product description
- price (decimal 10,2) - Product price
- image (string) - Product image/media ID
- is_active (boolean) - Active status
- stock (integer) - Base stock level
- category_id (bigint) - Foreign key to categories
- created_at (timestamp)
- updated_at (timestamp)
```

### product_variants table (new)

```sql
- id (bigint) - Primary key
- product_id (bigint) - Foreign key to products (ON DELETE CASCADE)
- name (string) - Variant name (e.g., "Red", "Large", "16GB")
- sku (string) - Unique variant SKU
- image (string) - Variant image/media ID
- description (text) - Variant-specific description
- stock (integer) - Variant stock level
- is_active (boolean) - Variant active status
- created_at (timestamp)
- updated_at (timestamp)
```

## Model Relationships

### Product Model

```php
// Relationship
public function variants(): HasMany
{
    return $this->hasMany(ProductVariant::class);
}

// Access
$product->variants; // Collection of ProductVariant models
$product->variants()->where('is_active', true)->get(); // Only active
```

### ProductVariant Model

```php
// Relationship
public function product(): BelongsTo
{
    return $this->belongsTo(Product::class);
}

// Access
$variant->product; // Parent Product model
```

## Filament Admin Usage

### Create/Edit Product with Variants

1. Navigate to Admin → Sklep → Produkty
2. Create or edit a product
3. Fill basic info (title, slug, category, price, stock, image)
4. Optionally set base product SKU
5. Scroll to "Warianty produktu" section
6. Click "Dodaj wariant" to add variants
7. For each variant, fill:
    - name: Descriptive name
    - sku: Unique identifier
    - image: Variant-specific image
    - description: Variant-specific description
    - stock: Stock for this variant
    - is_active: Toggle to enable/disable
8. Save the product

### Variant Management

- Edit variant: Click on variant in repeater, modify, save
- Delete variant: Click delete icon on variant card
- Reorder variants: Drag to reorder in the form (if supported by Filament version)

## Frontend Integration

### ProductInfo Component

The ProductInfo Vue component automatically handles variants:

```javascript
// Automatically displays:
- Variant selector buttons for active variants
- Variant-specific image (fallback to product image)
- Variant-specific description (fallback to product description)
- Variant-specific SKU (fallback to product SKU)
- Variant-specific stock

// When adding to cart:
- Passes variant_id, variant_name, variant_sku, variant_image
- Full variant information is preserved in cart
```

### Cart Data Structure (with variant)

```javascript
{
  id: 1,
  title: "Product Name",
  price: 99.99,
  variant_id: 5,
  variant_name: "Red Large",
  variant_sku: "RED-LARGE-001",
  variant_image: "...",
  sku: "RED-LARGE-001",
  quantity: 2,
  image_url: "..."
}
```

## Query Examples

### Get active variants for a product

```php
$product->variants()->where('is_active', true)->get();
```

### Get product with active variants only

```php
Product::with(['variants' => function($query) {
    $query->where('is_active', true);
}])->find($id);
```

### Check if product has variants

```php
if ($product->variants()->count() > 0) {
    // Product has variants
}
```

### Get variant by SKU

```php
ProductVariant::where('sku', 'RED-LARGE-001')->first();
```

### Get total stock (product + all variants)

```php
$totalStock = $product->stock + $product->variants()->sum('stock');
```

### Create a variant programmatically

```php
$product->variants()->create([
    'name' => 'Red Large',
    'sku' => 'RED-LARGE-001',
    'image' => 123, // media ID
    'description' => 'This is a red large variant',
    'stock' => 10,
    'is_active' => true,
]);
```

### Update variant stock

```php
$variant = ProductVariant::find($id);
$variant->update(['stock' => $variant->stock - $quantity]);
```

## Frontend Data Access

### Via Inertia Props

```javascript
// Component receives product from backend
const product = page.props.product;

// Access variants
product.variants.forEach((variant) => {
    console.log(variant.name, variant.sku, variant.stock);
});
```

### Image URL Resolution

Both Product and ProductVariant models resolve image URLs:

```php
$product->image_url // Resolved image URL
$variant->image_url // Resolved image URL

// Automatically handles:
// - Numeric IDs (resolves from media library)
// - Direct URLs
// - Storage paths
// - Admin vs frontend URL formatting
```

## Important Notes

1. **SKU Uniqueness**:
    - Product SKU is optional but unique if set
    - Variant SKU is required and always unique
    - You cannot have duplicate SKUs across both tables

2. **Stock Management**:
    - Product and variants track stock independently
    - When displaying availability, check variant stock if variant is selected
    - Implement logic to reduce stock on order completion

3. **Media Library**:
    - Both product and variant images use the media library
    - Store numeric media IDs in database
    - Use getImageUrlAttribute() for proper resolution

4. **Cascading Delete**:
    - Deleting a product automatically deletes all its variants
    - This is enforced at the database level (ON DELETE CASCADE)

5. **Performance**:
    - Use eager loading: `with('variants')` to avoid N+1 queries
    - Only retrieve active variants when displaying: `where('is_active', true)`

## Migration Rollback

If needed to rollback variants implementation:

```bash
./vendor/bin/sail artisan migrate:rollback --step=1
```

This will:

- Drop the `product_variants` table
- Remove `sku` column from `products` table
