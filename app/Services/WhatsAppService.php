<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class WhatsAppService
{
    /**
     * Send order details to WhatsApp with images
     */
    public function sendOrderNotification(Order $order, string $phoneNumber): array
    {
        try {
            // Get order items
            $items = DB::table('order_items')->where('order_id', $order->id)->get();
            
            // Format phone number (remove spaces, dashes, etc.)
            $phone = preg_replace('/[^0-9+]/', '', $phoneNumber);
            
            // Add country code if not present
            if (!str_starts_with($phone, '+')) {
                $phone = '+20' . ltrim($phone, '0'); // Egypt country code
            }
            
            $results = [];
            
            // If there are many items (more than 5), split into batches
            $itemsArray = $items->toArray();
            $itemCount = count($itemsArray);
            
            if ($itemCount > 5) {
                // Send in batches: message + 5 images per batch
                $batches = array_chunk($itemsArray, 5);
                
                foreach ($batches as $batchIndex => $batch) {
                    $batchNumber = $batchIndex + 1;
                    $totalBatches = count($batches);
                    
                    // Build message for this batch
                    $batchMessage = $this->buildBatchMessage($order, $batch, $batchNumber, $totalBatches);
                    
                    // Send batch message
                    $results[] = $this->sendWhatsAppMessage($phone, $batchMessage);
                    
                    // Send images for this batch
                    foreach ($batch as $item) {
                        $product = Product::where('slug', $item->product_slug)->first();
                        if ($product && $product->image) {
                            $imageUrl = $this->getFullImageUrl($product->image);
                            $caption = "{$item->title} - Qty: {$item->qty} - {$item->price} EGP";
                            $results[] = $this->sendWhatsAppImage($phone, $imageUrl, $caption);
                            usleep(500000);
                        }
                    }
                }
            } else {
                // Send single message with all items
                $message = $this->buildOrderMessage($order, $items);
                $results[] = $this->sendWhatsAppMessage($phone, $message);
                
                // Send product images
                foreach ($items as $item) {
                    $product = Product::where('slug', $item->product_slug)->first();
                    if ($product && $product->image) {
                        $imageUrl = $this->getFullImageUrl($product->image);
                        $caption = "{$item->title} - Qty: {$item->qty} - {$item->price} EGP";
                        $results[] = $this->sendWhatsAppImage($phone, $imageUrl, $caption);
                        usleep(500000);
                    }
                }
            }
            
            return [
                'success' => true,
                'message' => 'Order details and images sent successfully',
                'results' => $results,
            ];
            
        } catch (\Exception $e) {
            \Log::error("WhatsApp send failed for order {$order->id}: {$e->getMessage()}");
            
            return [
                'success' => false,
                'message' => 'Failed to send notification: ' . $e->getMessage(),
            ];
        }
    }
    
    /**
     * Build order message text in Arabic
     */
    private function buildOrderMessage(Order $order, $items): string
    {
        $governorateArabic = $this->getGovernorateArabicName($order->governorate);
        
        $message = "*طلب جديد رقم #{$order->id}*\n";
        $message .= "==================\n\n";
        
        $message .= "*العميل:* {$order->first_name} {$order->last_name}\n";
        $message .= "*الإيميل:* {$order->email}\n";
        $message .= "*الموبايل:* {$order->phone}\n";
        
        if ($governorateArabic) {
            $message .= "*المحافظة:* {$governorateArabic}\n";
        }
        
        $message .= "*العنوان:* {$order->address}\n\n";
        $message .= "==================\n";
        $message .= "*المنتجات:*\n\n";
        
        $itemCount = count($items);
        foreach ($items as $index => $item) {
            $itemTotal = $item->price * $item->qty;
            $message .= ($index + 1) . ". *{$item->title}*\n";
            $message .= "   الكمية: {$item->qty}\n";
            $message .= "   السعر: {$item->price} جنيه\n";
            $message .= "   الإجمالي: {$itemTotal} جنيه\n\n";
        }
        
        $message .= "==================\n";
        $message .= "*المبلغ الإجمالي: {$order->total} جنيه*\n";
        $message .= "==================\n\n";
        
        if ($order->message && trim($order->message) !== '' && trim($order->message) !== 'Cart checkout') {
            $message .= "*ملاحظات:* {$order->message}\n\n";
        }
        
        $message .= "التاريخ: " . $order->created_at->format('Y-m-d H:i A');
        
        return $message;
    }
    
    /**
     * Get full image URL
     */
    private function getFullImageUrl(string $imagePath): string
    {
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            return $imagePath;
        }
        
        // If using local storage
        if (Storage::disk('public')->exists($imagePath)) {
            return url(Storage::url($imagePath));
        }
        
        return url($imagePath);
    }
    
    /**
     * Send WhatsApp text message
     * 
     * Note: This method uses a placeholder implementation.
     * You need to integrate with a WhatsApp Business API provider like:
     * - Twilio
     * - WhatsApp Cloud API
     * - Vonage
     * - MessageBird
     */
    private function sendWhatsAppMessage(string $phone, string $message): array
    {
        // Example using WhatsApp Cloud API (Meta)
        // You need to set up these environment variables:
        // WHATSAPP_API_URL, WHATSAPP_API_TOKEN, WHATSAPP_PHONE_NUMBER_ID
        
        $apiUrl = env('WHATSAPP_API_URL');
        $apiToken = env('WHATSAPP_API_TOKEN');
        $phoneNumberId = env('WHATSAPP_PHONE_NUMBER_ID');
        
        if (!$apiUrl || !$apiToken || !$phoneNumberId) {
            \Log::warning("WhatsApp API not configured. Message would be: {$message}");
            return ['success' => true, 'simulated' => true];
        }
        
        $response = Http::withToken($apiToken)
            ->post("{$apiUrl}/{$phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $phone,
                'type' => 'text',
                'text' => [
                    'body' => $message
                ]
            ]);
        
        return [
            'success' => $response->successful(),
            'response' => $response->json(),
        ];
    }
    
    /**
     * Send WhatsApp image
     */
    private function sendWhatsAppImage(string $phone, string $imageUrl, string $caption = ''): array
    {
        $apiUrl = env('WHATSAPP_API_URL');
        $apiToken = env('WHATSAPP_API_TOKEN');
        $phoneNumberId = env('WHATSAPP_PHONE_NUMBER_ID');
        
        if (!$apiUrl || !$apiToken || !$phoneNumberId) {
            return ['success' => true, 'simulated' => true];
        }
        
        $response = Http::withToken($apiToken)
            ->post("{$apiUrl}/{$phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $phone,
                'type' => 'image',
                'image' => [
                    'link' => $imageUrl,
                    'caption' => $caption
                ]
            ]);
        
        return [
            'success' => $response->successful(),
            'response' => $response->json(),
        ];
    }
    
    /**
     * Build batch message for large orders
     */
    private function buildBatchMessage(Order $order, array $batchItems, int $batchNumber, int $totalBatches): string
    {
        $governorateArabic = $this->getGovernorateArabicName($order->governorate);
        
        $message = "*طلب رقم #{$order->id}*";
        
        if ($totalBatches > 1) {
            $message .= " (جزء {$batchNumber} من {$totalBatches})";
        }
        
        $message .= "\n==================\n\n";
        
        if ($batchNumber === 1) {
            $message .= "*العميل:* {$order->first_name} {$order->last_name}\n";
            $message .= "*الموبايل:* {$order->phone}\n";
            if ($governorateArabic) {
                $message .= "*المحافظة:* {$governorateArabic}\n";
            }
            $message .= "*العنوان:* {$order->address}\n\n";
            $message .= "==================\n";
        }
        
        $message .= "*المنتجات:*\n\n";
        
        foreach ($batchItems as $index => $item) {
            $itemTotal = $item->price * $item->qty;
            $message .= "- *{$item->title}*\n";
            $message .= "  الكمية: {$item->qty} | السعر: {$item->price} جنيه\n";
            $message .= "  الإجمالي: {$itemTotal} جنيه\n\n";
        }
        
        if ($batchNumber === $totalBatches) {
            $message .= "==================\n";
            $message .= "*المبلغ الإجمالي الكلي: {$order->total} جنيه*\n";
            $message .= "==================";
        }
        
        return $message;
    }
    
    /**
     * Get governorate name in Arabic
     */
    private function getGovernorateArabicName(?string $governorateEn): ?string
    {
        if (!$governorateEn) {
            return null;
        }
        
        $governorates = config('governorates.egypt', []);
        return $governorates[$governorateEn] ?? $governorateEn;
    }
    
    /**
     * Generate WhatsApp link (alternative method)
     */
    public function generateWhatsAppLink(Order $order, string $phoneNumber): string
    {
        $items = DB::table('order_items')->where('order_id', $order->id)->get();
        $message = $this->buildOrderMessage($order, $items);
        
        // Clean phone number
        $phone = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Add country code if not present
        if (!str_starts_with($phone, '20')) {
            $phone = '20' . ltrim($phone, '0');
        }
        
        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }
}
