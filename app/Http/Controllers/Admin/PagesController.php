<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PagesController extends Controller
{

    /**
     * Show Home Page Management
     */
    public function home()
    {
        $homeSettings = [
            'hero_slides' => $this->getHeroSlides()
        ];

        $categories = json_decode(Setting::get('home_categories', '[]'), true) ?: [];
        $features = json_decode(Setting::get('home_features', '[]'), true) ?: [];

        $products = Product::where('status', 'published')->orderBy('title')->get();

        return view('admin.pages.home', compact('homeSettings', 'categories', 'features', 'products'));
    }

    /**
     * Update Home Page Settings
     */
    public function updateHome(Request $request)
    {
        $request->validate([
            'hero_slides' => 'nullable|array',
            'hero_slides.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'hero_slides.*.mobile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'hero_slides.*.title' => 'nullable|string|max:120',
            'hero_slides.*.subtitle' => 'nullable|string|max:160',
            'hero_slides.*.button_text' => 'nullable|string|max:50',
            'hero_slides.*.button_link' => 'nullable|string|max:255',

            'categories' => 'nullable|array|max:4',
            'categories.*.title' => 'nullable|string|max:100',
            'categories.*.subtitle' => 'nullable|string|max:150',
            'categories.*.link' => 'nullable|string|max:255',
            'categories.*.visible' => 'nullable|boolean',
            'categories.*.order' => 'nullable|integer|min:0|max:999',
            'categories.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',

            'features' => 'nullable|array|max:6',
            'features.*.icon' => 'nullable|string|max:100',
            'features.*.title' => 'nullable|string|max:100',
            'features.*.description' => 'nullable|string|max:255',
            'features.*.visible' => 'nullable|boolean',
            'features.*.order' => 'nullable|integer|min:0|max:999',
        ]);

        try {
            DB::beginTransaction();

            $this->processHeroSlides($request);
            $this->processCategories($request);
            $this->processFeatures($request);

            DB::commit();
            return redirect()->route('admin.pages.home')->with('success', 'Home page settings updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to update home page settings: ' . $e->getMessage());
        }
    }

    /**
     * Show About Page Management
     */
    public function about()
    {
        $aboutSettings = [
            'story_image' => Setting::get('about_story_image', ''),
            'description_paragraph_1' => Setting::get('about_description_paragraph_1', ''),
            'description_paragraph_2' => Setting::get('about_description_paragraph_2', ''),
            'description_paragraph_3' => Setting::get('about_description_paragraph_3', ''),
            'mission_content' => Setting::get('about_mission_content', ''),
            'vision_content' => Setting::get('about_vision_content', ''),
        ];

        return view('admin.pages.about', compact('aboutSettings'));
    }

    /**
     * Update About Page Settings
     */
    public function updateAbout(Request $request)
    {
        $request->validate([
            'story_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'description_paragraph_1' => 'nullable|string',
            'description_paragraph_2' => 'nullable|string',
            'description_paragraph_3' => 'nullable|string',
            'mission_content' => 'nullable|string',
            'vision_content' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            if ($request->hasFile('story_image')) {
                $oldImage = Setting::get('about_story_image');
                if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }
                $path = $request->file('story_image')->store('pages/about', 'public');
                Setting::set('about_story_image', $path);
            }

            $textFields = [
                'about_description_paragraph_1',
                'about_description_paragraph_2',
                'about_description_paragraph_3',
                'about_mission_content',
                'about_vision_content'
            ];

            foreach ($textFields as $field) {
                $requestField = str_replace('about_', '', $field);
                if ($request->has($requestField)) {
                    Setting::set($field, $request->input($requestField));
                }
            }

            DB::commit();
            return redirect()->route('admin.pages.about')->with('success', 'About page settings updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to update about page settings: ' . $e->getMessage());
        }
    }

    /**
     * Show Contact Page Management
     */
    public function contact()
    {
        $contactSettings = [
            'contact_title' => Setting::get('contact_information_title', 'Contact Information'),
            'address_title' => Setting::get('contact_address_title', 'Our Address'),
            'address_content' => Setting::get('contact_address_content', ''),
            'email_title' => Setting::get('contact_email_title', 'Email Us'),
            'email_content' => Setting::get('contact_email_content', ''),
            'phone_title' => Setting::get('contact_phone_title', 'Call Us'),
            'phone_content' => Setting::get('contact_phone_content', ''),
            'map_embed_url' => Setting::get('contact_map_embed_url', ''),
        ];

        return view('admin.pages.contact', compact('contactSettings'));
    }

    /**
     * Update Contact Page Settings
     */
    public function updateContact(Request $request)
    {
        $request->validate([
            'contact_title' => 'nullable|string|max:255',
            'address_title' => 'nullable|string|max:255',
            'address_content' => 'nullable|string',
            'email_title' => 'nullable|string|max:255',
            'email_content' => 'nullable|email|max:255',
            'phone_title' => 'nullable|string|max:255',
            'phone_content' => 'nullable|string|max:50',
            'map_embed_url' => 'nullable|url',
        ]);

        try {
            DB::beginTransaction();

            $fieldMappings = [
                'contact_information_title' => 'contact_title',
                'contact_address_title' => 'address_title',
                'contact_address_content' => 'address_content',
                'contact_email_title' => 'email_title',
                'contact_email_content' => 'email_content',
                'contact_phone_title' => 'phone_title',
                'contact_phone_content' => 'phone_content',
                'contact_map_embed_url' => 'map_embed_url'
            ];

            foreach ($fieldMappings as $dbField => $requestField) {
                if ($request->has($requestField)) {
                    Setting::set($dbField, $request->input($requestField));
                }
            }

            DB::commit();
            return redirect()->route('admin.pages.contact')->with('success', 'Contact page settings updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to update contact page settings: ' . $e->getMessage());
        }
    }

    // -------------------------------------------------------------------------
    // Private Helpers
    // -------------------------------------------------------------------------

    private function getHeroSlides(): array
    {
        $heroSlides = json_decode(Setting::get('home_hero_slides', '[]'), true);

        if (empty($heroSlides)) {
            // Backward compatibility
            $legacySlides = [];
            for ($i = 1; $i <= 3; $i++) {
                $img = Setting::get("home_hero_slide_$i");
                if ($img) {
                    $legacySlides[] = [
                        'image' => $img,
                        'mobile_image' => '',
                        'title' => Setting::get('home_hero_title', ''),
                        'subtitle' => Setting::get('home_hero_subtitle', ''),
                        'button_text' => Setting::get('home_hero_button_text', ''),
                        'button_link' => Setting::get('home_hero_button_link', ''),
                    ];
                }
            }
            $heroSlides = !empty($legacySlides) ? $legacySlides : array_fill(0, 3, [
                'image' => '',
                'mobile_image' => '',
                'title' => '',
                'subtitle' => '',
                'button_text' => '',
                'button_link' => ''
            ]);
        }

        // Ensure at least 3 slots and add mobile_image if missing
        while (count($heroSlides) < 3) {
            $heroSlides[] = ['image' => '', 'mobile_image' => '', 'title' => '', 'subtitle' => '', 'button_text' => '', 'button_link' => ''];
        }

        // Add mobile_image field to existing slides if missing
        foreach ($heroSlides as &$slide) {
            if (!isset($slide['mobile_image'])) {
                $slide['mobile_image'] = '';
            }
        }

        return $heroSlides;
    }

    private function processHeroSlides(Request $request): void
    {
        if (!$request->has('hero_slides')) {
            return;
        }

        $currentSlides = json_decode(Setting::get('home_hero_slides', '[]'), true) ?: [];
        $newSlides = [];

        foreach ($request->input('hero_slides') as $index => $slideData) {
            $imagePath = $slideData['existing_image'] ?? ($currentSlides[$index]['image'] ?? '');
            $mobileImagePath = $slideData['existing_mobile_image'] ?? ($currentSlides[$index]['mobile_image'] ?? '');

            if ($request->hasFile("hero_slides.$index.image")) {
                if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $request->file("hero_slides.$index.image")->store('pages/home/slider', 'public');
            } elseif (empty($request->input("hero_slides.$index.existing_image")) && !empty($currentSlides[$index]['image'])) {
                // Image removed
                if (Storage::disk('public')->exists($currentSlides[$index]['image'])) {
                    Storage::disk('public')->delete($currentSlides[$index]['image']);
                }
                $imagePath = '';
            }

            if ($request->hasFile("hero_slides.$index.mobile_image")) {
                if ($mobileImagePath && Storage::disk('public')->exists($mobileImagePath)) {
                    Storage::disk('public')->delete($mobileImagePath);
                }
                $mobileImagePath = $request->file("hero_slides.$index.mobile_image")->store('pages/home/slider/mobile', 'public');
            } elseif (empty($request->input("hero_slides.$index.existing_mobile_image")) && !empty($currentSlides[$index]['mobile_image'])) {
                // Image removed
                if (Storage::disk('public')->exists($currentSlides[$index]['mobile_image'])) {
                    Storage::disk('public')->delete($currentSlides[$index]['mobile_image']);
                }
                $mobileImagePath = '';
            }

            $newSlides[] = [
                'image' => $imagePath,
                'mobile_image' => $mobileImagePath,
                'title' => $slideData['title'] ?? '',
                'subtitle' => $slideData['subtitle'] ?? '',
                'button_text' => $slideData['button_text'] ?? '',
                'button_link' => $slideData['button_link'] ?? '',
            ];
        }

        $newSlides = array_filter($newSlides, function ($slide) {
            return !empty($slide['image']);
        });

        $newSlides = array_values($newSlides);

        Setting::set('home_hero_slides', json_encode($newSlides));
    }

    private function processCategories(Request $request): void
    {
        $categories = [];
        foreach ((array) $request->input('categories', []) as $idx => $cat) {
            $title = trim($cat['title'] ?? '');
            if ($title === '')
                continue;

            $existingImage = trim($cat['existing_image'] ?? '');

            if ($request->hasFile("categories.$idx.image")) {
                if ($existingImage && Storage::disk('public')->exists($existingImage)) {
                    Storage::disk('public')->delete($existingImage);
                }
                $existingImage = $request->file("categories.$idx.image")->store('pages/home/categories', 'public');
            }

            $categories[] = [
                'title' => $title,
                'subtitle' => trim($cat['subtitle'] ?? ''),
                'link' => trim($cat['link'] ?? ''),
                'visible' => (bool) ($cat['visible'] ?? false),
                'order' => (int) ($cat['order'] ?? $idx),
                'image' => $existingImage,
            ];
        }

        usort($categories, fn($a, $b) => ($a['order'] <=> $b['order']));
        Setting::set('home_categories', json_encode($categories));
    }

    private function processFeatures(Request $request): void
    {
        $features = [];
        foreach ((array) $request->input('features', []) as $idx => $feat) {
            $title = trim($feat['title'] ?? '');
            if ($title === '')
                continue;

            $features[] = [
                'icon' => trim($feat['icon'] ?? 'fas fa-check-circle'),
                'title' => $title,
                'description' => trim($feat['description'] ?? ''),
                'visible' => (bool) ($feat['visible'] ?? false),
                'order' => (int) ($feat['order'] ?? $idx),
            ];
        }

        usort($features, fn($a, $b) => ($a['order'] <=> $b['order']));
        Setting::set('home_features', json_encode($features));
    }
}
