<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\BulkInquiry;
use App\Models\CatalogCollection;
use App\Models\ContactMessage;
use App\Models\ContentPage;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Reel;
use App\Models\Review;
use App\Services\SettingsStore;
use App\Support\Html;
use App\Support\Media;
use App\Support\Slugs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ContentAdminController extends Controller
{
    public function coupons(): Response
    {
        return Inertia::render('admin/coupons/index', [
            'coupons' => Coupon::query()->latest()->get(),
        ]);
    }

    public function storeCoupon(Request $request): RedirectResponse
    {
        Coupon::query()->create($this->couponData($request));
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Coupon saved.']);

        return back();
    }

    public function updateCoupon(Request $request, Coupon $coupon): RedirectResponse
    {
        $coupon->update($this->couponData($request, $coupon));
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Coupon updated.']);

        return back();
    }

    public function destroyCoupon(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back();
    }

    public function reviews(): Response
    {
        return Inertia::render('admin/reviews/index', [
            'reviews' => Review::query()->with('product:id,name,slug')->latest()->paginate(20),
        ]);
    }

    public function updateReview(Request $request, Review $review): RedirectResponse
    {
        $review->is_approved = $request->boolean('is_approved');
        $review->save();

        return back();
    }

    public function destroyReview(Review $review): RedirectResponse
    {
        $review->delete();

        return back();
    }

    public function banners(): Response
    {
        return Inertia::render('admin/banners/index', [
            'banners' => Banner::query()->orderBy('sort_order')->get()->map(fn (Banner $banner): array => [
                ...$banner->toArray(),
                'image_url' => Media::url($banner->image),
            ]),
        ]);
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $banner = Banner::query()->create($this->bannerData($request));
        $this->bannerImage($request, $banner);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Banner saved.']);

        return back();
    }

    public function updateBanner(Request $request, Banner $banner): RedirectResponse
    {
        $banner->update($this->bannerData($request));
        $this->bannerImage($request, $banner);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Banner updated.']);

        return back();
    }

    public function destroyBanner(Banner $banner): RedirectResponse
    {
        Media::delete($banner->image);
        $banner->delete();

        return back();
    }

    public function reels(): Response
    {
        return Inertia::render('admin/reels/index', [
            'reels' => Reel::query()->with('product:id,name')->orderBy('sort_order')->get(),
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function storeReel(Request $request): RedirectResponse
    {
        Reel::query()->create($this->reelData($request));
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Reel saved.']);

        return back();
    }

    public function updateReel(Request $request, Reel $reel): RedirectResponse
    {
        $reel->update($this->reelData($request));
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Reel updated.']);

        return back();
    }

    public function destroyReel(Reel $reel): RedirectResponse
    {
        $reel->delete();

        return back();
    }

    public function inquiries(): Response
    {
        return Inertia::render('admin/inquiries/index', [
            'inquiries' => BulkInquiry::query()->latest()->paginate(20),
        ]);
    }

    public function updateInquiry(Request $request, BulkInquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,contacted,quoted,closed'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);
        $inquiry->update($data);

        return back();
    }

    public function messages(): Response
    {
        return Inertia::render('admin/messages/index', [
            'messages' => ContactMessage::query()->latest()->paginate(20),
        ]);
    }

    public function readMessage(ContactMessage $message): RedirectResponse
    {
        $message->is_read = true;
        $message->save();

        return back();
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back();
    }

    public function pages(): Response
    {
        return Inertia::render('admin/pages/index', [
            'pages' => ContentPage::query()->orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function storePage(Request $request): RedirectResponse
    {
        ContentPage::query()->create($this->pageData($request));
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Page saved.']);

        return back();
    }

    public function updatePage(Request $request, ContentPage $page): RedirectResponse
    {
        $page->update($this->pageData($request, $page));
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Page updated.']);

        return back();
    }

    public function destroyPage(ContentPage $page): RedirectResponse
    {
        $page->delete();

        return back();
    }

    public function homepage(SettingsStore $settings): Response
    {
        return Inertia::render('admin/homepage', [
            'home' => $settings->homepage(),
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'brands' => Brand::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'collections' => CatalogCollection::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function updateHomepage(Request $request, SettingsStore $settings): RedirectResponse
    {
        $data = $request->validate([
            'featured_title' => ['required', 'string', 'max:120'],
            'featured_subtitle' => ['nullable', 'string', 'max:300'],
            'collections_title' => ['required', 'string', 'max:120'],
            'spotlight_title' => ['required', 'string', 'max:120'],
            'reels_title' => ['required', 'string', 'max:120'],
            'offer_title' => ['required', 'string', 'max:120'],
            'bulk_title' => ['required', 'string', 'max:120'],
            'bulk_copy' => ['nullable', 'string', 'max:400'],
            'festival_enabled' => ['nullable', 'boolean'],
            'festival_title' => ['nullable', 'string', 'max:120'],
            'festival_subtitle' => ['nullable', 'string', 'max:300'],
            'festival_effects' => ['nullable', 'array'],
            'festival_effects.*' => ['string', 'in:lights,diyas,sparkle,petals,shimmer'],
            'festival_collection_id' => ['nullable', 'integer'],
            'featured_product_ids' => ['nullable', 'array'],
            'featured_product_ids.*' => ['integer'],
            'spotlight_brand_id' => ['nullable', 'integer'],
        ]);

        $data['festival_enabled'] = $request->boolean('festival_enabled');
        $data['festival_effects'] = array_values($data['festival_effects'] ?? []);
        $data['festival_collection_id'] = ($data['festival_collection_id'] ?? '') !== '' ? (int) $data['festival_collection_id'] : null;

        $settings->put([
            'homepage.config' => json_encode($data) ?: '{}',
        ]);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Homepage updated.']);

        return back();
    }

    public function settings(SettingsStore $settings): Response
    {
        return Inertia::render('admin/settings', [
            'values' => $settings->all(),
            'logo_url' => Media::url($settings->get('general.logo') ?: null),
        ]);
    }

    public function updateSettings(Request $request, SettingsStore $settings): RedirectResponse
    {
        $data = $request->validate([
            'general.site_name' => ['required', 'string', 'max:120'],
            'general.tagline' => ['nullable', 'string', 'max:180'],
            'general.email' => ['nullable', 'email', 'max:255'],
            'general.phone' => ['nullable', 'string', 'max:40'],
            'general.whatsapp' => ['nullable', 'string', 'max:20'],
            'general.address' => ['nullable', 'string', 'max:300'],
            'general.announcement' => ['nullable', 'string', 'max:180'],
            'seo.title' => ['nullable', 'string', 'max:180'],
            'seo.description' => ['nullable', 'string', 'max:320'],
            'seo.keywords' => ['nullable', 'string', 'max:255'],
            'social.instagram' => ['nullable', 'string', 'max:255'],
            'social.facebook' => ['nullable', 'string', 'max:255'],
            'social.youtube' => ['nullable', 'string', 'max:255'],
            'social.pinterest' => ['nullable', 'string', 'max:255'],
            'commerce.currency_symbol' => ['required', 'string', 'max:4'],
            'commerce.currency_code' => ['required', 'string', 'max:8'],
            'commerce.shipping_flat' => ['required', 'numeric', 'min:0'],
            'commerce.free_shipping_over' => ['required', 'numeric', 'min:0'],
            'commerce.tax_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'commerce.upi_id' => ['nullable', 'string', 'max:80'],
            'commerce.bank_details' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $payload = [];

        foreach ($data as $key => $value) {
            if ($key === 'logo') {
                continue;
            }

            if (is_array($value)) {
                foreach ($value as $child => $childValue) {
                    $payload[$key.'.'.$child] = $childValue === null ? '' : (string) $childValue;
                }

                continue;
            }

            $payload[$key] = $value === null ? '' : (string) $value;
        }

        $payload['commerce.cod_enabled'] = $request->boolean('commerce.cod_enabled') ? '1' : '0';

        if ($request->hasFile('logo')) {
            Media::delete($settings->get('general.logo') ?: null);
            $file = $request->file('logo');

            if ($file) {
                $payload['general.logo'] = Media::store($file, 'brand');
            }
        }

        $settings->put($payload);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Settings saved.']);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function couponData(Request $request, ?Coupon $coupon = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('coupons', 'code')->ignore($coupon?->id)],
            'type' => ['required', 'in:percent,fixed'],
            'value' => ['required', 'numeric', 'min:0'],
            'min_order' => ['nullable', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:180'],
        ]);

        return [
            'code' => strtoupper($data['code']),
            'type' => $data['type'],
            'value' => $data['value'],
            'min_order' => $data['min_order'] ?? 0,
            'max_discount' => ($data['max_discount'] ?? '') !== '' ? $data['max_discount'] : null,
            'usage_limit' => ($data['usage_limit'] ?? '') !== '' ? $data['usage_limit'] : null,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function bannerData(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'subtitle' => ['nullable', 'string', 'max:240'],
            'link' => ['nullable', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:40'],
            'placement' => ['required', 'in:hero,promo,mid'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'offer_code' => ['nullable', 'string', 'max:40'],
            'effects' => ['nullable', 'array'],
            'effects.*' => ['string', 'in:lights,diyas,sparkle,petals,shimmer'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        return [
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'link' => $data['link'] ?? null,
            'button_text' => $data['button_text'] ?? null,
            'offer_code' => isset($data['offer_code']) && $data['offer_code'] !== '' ? strtoupper($data['offer_code']) : null,
            'effects' => array_values($data['effects'] ?? []),
            'placement' => $data['placement'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function bannerImage(Request $request, Banner $banner): void
    {
        if (! $request->hasFile('image')) {
            return;
        }

        Media::delete($banner->image);
        $file = $request->file('image');

        if ($file) {
            $banner->image = Media::store($file, 'banners');
            $banner->save();
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function reelData(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'caption' => ['nullable', 'string', 'max:240'],
            'video_url' => ['required', 'url', 'max:255'],
            'product_id' => ['nullable', 'exists:products,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'title' => $data['title'],
            'caption' => $data['caption'] ?? null,
            'video_url' => $data['video_url'],
            'product_id' => $data['product_id'] ?: null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function pageData(Request $request, ?ContentPage $page = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:160'],
            'type' => ['required', 'in:page,post'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'content' => ['nullable', 'string', 'max:50000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
        ]);

        return [
            'title' => $data['title'],
            'slug' => Slugs::unique(ContentPage::class, ($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'], $page?->id),
            'type' => $data['type'],
            'excerpt' => $data['excerpt'] ?? null,
            'content' => Html::clean($data['content'] ?? ''),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
            'show_in_footer' => $request->boolean('show_in_footer'),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'meta_keywords' => $data['meta_keywords'] ?? null,
        ];
    }
}
