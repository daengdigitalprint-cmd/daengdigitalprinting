<?php

namespace App\Helpers;

class SEO
{
    /**
     * Generate meta tags for products
     */
    public static function product($product)
    {
        return [
            'title' => $product->name . ' - Daeng Digital Printing',
            'description' => substr(strip_tags($product->description), 0, 160),
            'keywords' => $product->name . ', ' . $product->category?->name . ', toko online',
            'image' => $product->image,
            'url' => route('products.show', $product->slug),
            'type' => 'product',
            'price' => $product->sellingPrice(),
            'currency' => 'IDR',
        ];
    }

    /**
     * Generate meta tags for categories
     */
    public static function category($category)
    {
        return [
            'title' => $category->name . ' - Daeng Digital Printing',
            'description' => $category->description ?? 'Temukan produk ' . $category->name . ' terbaik di Daeng Digital Printing',
            'keywords' => $category->name . ', kategori, toko online',
            'image' => $category->image ?? asset('images/default-category.jpg'),
            'url' => route('categories.show', $category->slug),
            'type' => 'website',
        ];
    }

    /**
     * Generate default meta tags
     */
    public static function default($title = 'Daeng Digital Printing', $description = 'Percetakan murah Makassar untuk semua kebutuhan Anda! Cetak spanduk murah Makassar, banner murah, brosur, dan media promosi lainnya dengan kualitas terbaik dan harga terjangkau. Pesan sekarang, cepat & terpercaya!')
    {
        return [
            'title' => $title,
            'description' => $description,
            'keywords' => 'toko online, belanja online, produk berkualitas',
            'image' => asset('images/logo.png'),
            'url' => url()->current(),
            'type' => 'website',
        ];
    }

    /**
     * Generate structured data for products
     */
    public static function productStructuredData($product)
    {
        return [
            '@context' => 'https://schema.org/',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => strip_tags($product->description),
            'image' => $product->image,
            'sku' => $product->id,
            'offers' => [
                '@type' => 'Offer',
                'price' => $product->sellingPrice(),
                'priceCurrency' => 'IDR',
                'availability' => ($product->made_to_order || $product->stock > 0) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'url' => route('products.show', $product->slug),
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => $product->rating ?? 5,
                'reviewCount' => $product->review_count ?? 1,
            ],
        ];
    }
}