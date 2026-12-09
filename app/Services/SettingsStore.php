<?php

namespace App\Services;

use App\Models\Setting;
use App\Support\Media;
use Illuminate\Support\Facades\Cache;

final class SettingsStore
{
    public const CACHE_KEY = 'store.settings';

    /**
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'general.site_name' => 'Zari Studio',
            'general.tagline' => 'Gold plate and silver plate on brass, finished in Jaipur.',
            'general.logo' => '',
            'general.email' => 'hello@zari.test',
            'general.phone' => '+91 141 555 0148',
            'general.whatsapp' => '911415550148',
            'general.address' => 'Bench 2, Sitapura Industrial Area, Jaipur 302022',
            'general.announcement' => 'Gold plate and silver plate on brass. Not solid metal. Free shipping over ₹1,999.',
            'seo.title' => 'Zari Studio | Gold plated and silver plated jewellery, Jaipur',
            'seo.description' => '18k gold plate and rhodium silver plate on brass. Necklaces, earrings, rings, and bracelets from a plating bench in Sitapura. Not solid gold. Not sterling.',
            'seo.keywords' => 'gold plated jewellery, silver plated jewellery, Jaipur, brass jewellery, fashion jewellery, crystal jewellery',
            'seo.image' => '',
            'social.instagram' => 'https://instagram.com',
            'social.facebook' => 'https://facebook.com',
            'social.youtube' => 'https://youtube.com',
            'social.pinterest' => 'https://pinterest.com',
            'commerce.currency_symbol' => '₹',
            'commerce.currency_code' => 'INR',
            'commerce.shipping_flat' => '99',
            'commerce.free_shipping_over' => '1999',
            'commerce.tax_percent' => '0',
            'commerce.upi_id' => 'zari.studio@upi',
            'commerce.bank_details' => "Zari Studio\nAccount 50200077889901\nIFSC HDFC0000456\nSitapura, Jaipur",
            'commerce.cod_enabled' => '1',
        ];
    }

    /**
     * @return array<string, string|null>
     */
    public function all(): array
    {
        /** @var array<string, string|null> $stored */
        $stored = Cache::rememberForever(self::CACHE_KEY, function (): array {
            return Setting::query()->pluck('value', 'key')->all();
        });

        return array_merge(self::defaults(), $stored);
    }

    public function get(string $key, ?string $default = null): string
    {
        $value = $this->all()[$key] ?? $default ?? '';

        return (string) $value;
    }

    /**
     * @param  array<string, string|null>  $values
     */
    public function put(array $values): void
    {
        foreach ($values as $key => $value) {
            $group = strstr($key, '.', true);
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group !== false ? $group : 'general'],
            );
        }

        $this->forget();
    }

    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, mixed>
     */
    public function public(): array
    {
        return [
            'site_name' => $this->get('general.site_name'),
            'tagline' => $this->get('general.tagline'),
            'logo' => Media::url($this->get('general.logo') ?: null),
            'email' => $this->get('general.email'),
            'phone' => $this->get('general.phone'),
            'whatsapp' => $this->get('general.whatsapp'),
            'address' => $this->get('general.address'),
            'announcement' => $this->get('general.announcement'),
            'currency_symbol' => $this->get('commerce.currency_symbol', '₹'),
            'currency_code' => $this->get('commerce.currency_code', 'INR'),
            'free_shipping_over' => $this->get('commerce.free_shipping_over', '2499'),
            'shipping_flat' => $this->get('commerce.shipping_flat', '99'),
            'socials' => [
                'instagram' => $this->get('social.instagram'),
                'facebook' => $this->get('social.facebook'),
                'youtube' => $this->get('social.youtube'),
                'pinterest' => $this->get('social.pinterest'),
            ],
            'seo' => [
                'title' => $this->get('seo.title'),
                'description' => $this->get('seo.description'),
                'keywords' => $this->get('seo.keywords'),
                'image' => Media::url($this->get('seo.image') ?: null),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function homepage(): array
    {
        $raw = $this->get('homepage.config');
        $decoded = json_decode($raw, true);

        $defaults = [
            'featured_title' => 'On the counter',
            'featured_subtitle' => 'Pieces that are plated and packed this week.',
            'collections_title' => 'Edits',
            'spotlight_title' => 'Zari Studio',
            'reels_title' => 'On a person',
            'offer_title' => 'Under ₹999',
            'bulk_title' => 'Ordering for a shop?',
            'bulk_copy' => 'Boutiques and wedding orders. Tell us the piece, the finish, and how many.',
            'festival_enabled' => false,
            'festival_title' => '',
            'festival_subtitle' => '',
            'festival_effects' => ['lights', 'diyas', 'petals', 'sparkle'],
            'festival_collection_id' => null,
        ];

        if (! is_array($decoded)) {
            return $defaults;
        }

        return array_merge($defaults, $decoded);
    }
}
