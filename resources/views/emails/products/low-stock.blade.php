<x-mail::message>
# Warning: Low Stock Alert!

The product **{{ $product->name }}** is running out of stock.

- **Product Name:** {{ $product->name }}
- **SKU:** {{ $product->sku ?? 'N/A' }}
- **Remaining Stock:** {{ $product->stock ?? $product->quantity }}

Please restock this item as soon as possible to avoid order disruptions.

<x-mail::button :url="route('admin.catalog.products.show', $product->id)">
View Product in Admin Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message><x-mail::message>
# Warning: Low Stock Alert!

The product **{{ $product->name }}** is running out of stock.

- **Product Name:** {{ $product->name }}
- **SKU:** {{ $product->sku ?? 'N/A' }}
- **Remaining Stock:** {{ $product->stock ?? $product->quantity }}

Please restock this item as soon as possible to avoid order disruptions.

<x-mail::button :url="route('admin.catalog.products.show', $product->id)">
View Product in Admin Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
