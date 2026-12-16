<?php

namespace App\Helpers;

class WhatsAppHelper
{
    /**
     * Generate WhatsApp URL untuk inquiry produk
     */
    public static function generateProductInquiryUrl($product, $quantity = 1)
    {
        $number = config('whatsapp.number');
        $template = config('whatsapp.message_template.product_inquiry');
        
        $message = str_replace([
            '{product_name}',
            '{price}',
            '{quantity}',
            '{total}',
            '{product_url}'
        ], [
            $product->name,
            self::formatPrice($product->sellingPrice()),
            $quantity,
            self::formatPrice($product->sellingPrice() * $quantity),
            request()->url()
        ], $template);
        
        return self::generateWhatsAppUrl($number, $message);
    }
    
    /**
     * Generate WhatsApp URL untuk tracking order
     */
    public static function generateOrderInquiryUrl($order)
    {
        $number = config('whatsapp.number');
        $template = config('whatsapp.message_template.order_inquiry');
        
        $message = str_replace([
            '{order_id}',
            '{total}'
        ], [
            $order->order_number,
            self::formatPrice($order->total)
        ], $template);
        
        return self::generateWhatsAppUrl($number, $message);
    }
    
    /**
     * Generate WhatsApp URL untuk general inquiry
     */
    public static function generateGeneralInquiryUrl()
    {
        $number = config('whatsapp.number');
        $message = config('whatsapp.message_template.general_inquiry');
        
        return self::generateWhatsAppUrl($number, $message);
    }
    
    /**
     * Generate WhatsApp URL dengan nomor dan pesan
     */
    public static function generateWhatsAppUrl($number, $message)
    {
        $encodedMessage = urlencode($message);
        return "https://wa.me/{$number}?text={$encodedMessage}";
    }
    
    /**
     * Format harga ke format Indonesia
     */
    public static function formatPrice($price)
    {
        return 'Rp ' . number_format($price, 0, ',', '.');
    }
    
    /**
     * Get nomor WhatsApp dari konfigurasi
     */
    public static function getWhatsAppNumber()
    {
        return config('whatsapp.number');
    }
    
    /**
     * Get nama bisnis dari konfigurasi
     */
    public static function getBusinessName()
    {
        return config('whatsapp.business_name');
    }
} 