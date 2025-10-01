# Konfigurasi WhatsApp

## Setup

Untuk menggunakan fitur WhatsApp di aplikasi, tambahkan konfigurasi berikut ke file `.env`:

```env
# WhatsApp Configuration
WHATSAPP_NUMBER=6281234567890
WHATSAPP_BUSINESS_NAME=Daeng Digital Printing
```

## Penggunaan

### 1. Di Halaman Detail Produk

Tombol "Beli via WhatsApp" akan otomatis muncul di halaman detail produk. Ketika diklik, akan membuka WhatsApp dengan pesan yang sudah diformat.

### 2. Di Halaman Order

Untuk menambahkan tombol WhatsApp di halaman order, gunakan:

```php
// Di controller
$whatsappUrl = \App\Helpers\WhatsAppHelper::generateOrderInquiryUrl($order);

return Inertia::render('Orders/Show', [
    'order' => $order,
    'whatsapp' => [
        'order_inquiry_url' => $whatsappUrl
    ]
]);
```

### 3. Di Frontend Vue

```vue
<template>
    <button @click="contactViaWhatsApp" class="btn-whatsapp">
        Chat via WhatsApp
    </button>
</template>

<script setup>
const contactViaWhatsApp = () => {
    if (props.whatsapp?.order_inquiry_url) {
        window.open(props.whatsapp.order_inquiry_url, '_blank');
    }
};
</script>
```

## Template Pesan

Template pesan dapat dikustomisasi di `config/whatsapp.php`:

- `product_inquiry`: Pesan untuk inquiry produk
- `order_inquiry`: Pesan untuk tracking order
- `general_inquiry`: Pesan untuk pertanyaan umum

## Helper Functions

### WhatsAppHelper::generateProductInquiryUrl($product, $quantity)
Generate URL WhatsApp untuk inquiry produk

### WhatsAppHelper::generateOrderInquiryUrl($order)
Generate URL WhatsApp untuk tracking order

### WhatsAppHelper::generateGeneralInquiryUrl()
Generate URL WhatsApp untuk pertanyaan umum

### whatsapp_url($type, $data)
Helper function global untuk generate URL WhatsApp

## Contoh Penggunaan

```php
// Di controller
use App\Helpers\WhatsAppHelper;

public function show(Product $product)
{
    return Inertia::render('Products/Show', [
        'product' => $product,
        'whatsapp' => [
            'product_inquiry_url' => WhatsAppHelper::generateProductInquiryUrl($product, 1)
        ]
    ]);
}
```

```vue
<!-- Di Vue component -->
<button @click="checkoutViaWhatsApp">
    Beli via WhatsApp
</button>

<script setup>
const checkoutViaWhatsApp = () => {
    if (props.whatsapp?.product_inquiry_url) {
        window.open(props.whatsapp.product_inquiry_url, '_blank');
    }
};
</script>
``` 