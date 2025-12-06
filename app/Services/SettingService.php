<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    /**
     * Cache key for all settings
     */
    private const CACHE_KEY = 'app_settings';
    
    /**
     * Cache duration in seconds (24 hours)
     */
    private const CACHE_TTL = 86400;

    /**
     * Get all settings (cached)
     */
    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Setting::pluck('value', 'key')->toArray();
        });
    }

    /**
     * Get a single setting value (from cached array)
     */
    public function get(string $key, $default = null)
    {
        $settings = $this->all();
        return $settings[$key] ?? $default;
    }

    /**
     * Set a setting value and clear cache
     */
    public function set(string $key, $value): void
    {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
        
        $this->clearCache();
    }

    /**
     * Set multiple settings at once
     */
    public function setMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        
        $this->clearCache();
    }

    /**
     * Clear the settings cache
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Get logo URL with cache-busting
     */
    public function getLogo(string $type = 'logo'): string
    {
        $defaultPath = $type === 'logo-footer' 
            ? 'assets/images/logo-footer.png' 
            : 'assets/images/logo.png';
            
        $logoPath = $this->get($type, $defaultPath);
        
        if (str_starts_with($logoPath, 'storage/')) {
            $filePath = public_path($logoPath);
            if (file_exists($filePath)) {
                return asset($logoPath) . '?v=' . filemtime($filePath);
            }
        }
        
        if (str_starts_with($logoPath, 'assets/')) {
            return asset($logoPath);
        }
        
        return asset($defaultPath);
    }

    /**
     * Get contact settings
     */
    public function getContactSettings(): array
    {
        return [
            'contact_title' => $this->get('contact_information_title', 'Contact Information'),
            'address_title' => $this->get('contact_address_title', 'Our Address'),
            'address_content' => $this->get('contact_address_content', ''),
            'email_title' => $this->get('contact_email_title', 'Email Us'),
            'email_content' => $this->get('contact_email_content', ''),
            'phone_title' => $this->get('contact_phone_title', 'Call Us'),
            'phone_content' => $this->get('contact_phone_content', ''),
            'map_embed_url' => $this->get('contact_map_embed_url', ''),
        ];
    }

    /**
     * Get social media settings
     */
    public function getSocialSettings(): array
    {
        return [
            'facebook' => $this->get('social_facebook', ''),
            'instagram' => $this->get('social_instagram', ''),
            'twitter' => $this->get('social_twitter', ''),
            'youtube' => $this->get('social_youtube', ''),
            'whatsapp' => $this->get('social_whatsapp', ''),
        ];
    }
}
