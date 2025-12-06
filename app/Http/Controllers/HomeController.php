<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $products = \Illuminate\Support\Facades\Cache::remember('home.products', 3600, function () {
            return Product::where('status', 'published')->latest()->take(6)->get();
        });

        if ($products->isEmpty()) {
            $products = collect([]);
        }


        // Retrieve slides from JSON or fallback to legacy
        $heroSlides = json_decode(Setting::get('home_hero_slides', '[]'), true);

        if (empty($heroSlides)) {
            // Backward compatibility: Construct slides from legacy fields
            $legacySlides = [];
            for ($i = 1; $i <= 3; $i++) {
                $img = Setting::get("home_hero_slide_$i");
                if ($img) {
                    $legacySlides[] = [
                        'image' => $img,
                        'title' => Setting::get('home_hero_title', 'Mansour Furniture'),
                        'subtitle' => Setting::get('home_hero_subtitle', 'Premium Furniture for Your Dream Space'),
                        'button_text' => Setting::get('home_hero_button_text', 'Explore Collection'),
                        'button_link' => Setting::get('home_hero_button_link', route('products.index')),
                    ];
                }
            }
            // If absolutely no data, provide default dummy slides
            $heroSlides = !empty($legacySlides) ? $legacySlides : [
                [
                    'image' => '',
                    'title' => 'Mansour Furniture',
                    'subtitle' => 'Premium Furniture for Your Dream Space',
                    'button_text' => 'Explore Collection',
                    'button_link' => route('products.index')
                ]
            ];
        }

        $homeSettings = [
            'hero_slides' => $heroSlides
        ];

        // Load editable home blocks
        $categories = json_decode(Setting::get('home_categories', '[]'), true) ?: [];
        $features = json_decode(Setting::get('home_features', '[]'), true) ?: [];

        // Latest approved reviews with rating >= 4
        $reviews = \Illuminate\Support\Facades\Cache::remember('home.reviews', 3600, function () {
            return \App\Models\Review::where('status', 'approved')
                ->where('rating', '>=', 4)
                ->latest()
                ->take(8)
                ->get()
                ->map(function ($r) {
                    $name = (string) ($r->name ?? '');
                    $initials = strtoupper(substr($name, 0, 1) . substr($name, -1));
                    return (object) [
                        'name' => $name,
                        'location' => '',
                        'comment' => (string) ($r->comment ?? ''),
                        'rating' => (int) ($r->rating ?? 5),
                        'initials' => $initials,
                    ];
                });
        });
        // Duplicate for seamless loop in UI
        $testimonials = $reviews->concat($reviews);

        return view('pages.home', compact('products', 'homeSettings', 'testimonials', 'categories', 'features'));
    }
}
