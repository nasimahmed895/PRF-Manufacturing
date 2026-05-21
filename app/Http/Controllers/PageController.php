<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function facilities(): View
    {
        return view('facilities');
    }

    public function products(): View
    {
        $categories = Category::orderBy('name')->get();
        $products   = Product::with('category')->latest()->get();

        return view('products', compact('categories', 'products'));
    }

    public function sustainability(): View
    {
        return view('sustainability');
    }

    public function achievements(): View
    {
        return view('achievements');
    }

    public function insights(): View
    {
        return view('insights', [
            'articles' => $this->articles(),
        ]);
    }

    public function contact(): View
    {
        return view('contact');
    }

    /**
     * @return array<int, array{name: string, category: string, image: string}>
     */
    private function productCatalog(): array
    {
        return [
            ['name' => 'Alpine Shell System', 'category' => 'Jackets', 'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=800&q=80'],
            ['name' => 'Meridian Parka', 'category' => 'Jackets', 'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&q=80'],
            ['name' => 'AeroGuard Windbreaker', 'category' => 'Windbreakers', 'image' => 'https://images.unsplash.com/photo-1544022613-e87ca75a784a?w=800&q=80'],
            ['name' => 'Velocity Lite Shell', 'category' => 'Windbreakers', 'image' => 'https://images.unsplash.com/photo-1611312440408-f396ce84e42a?w=800&q=80'],
            ['name' => 'Foundry Work Jacket', 'category' => 'Workwear', 'image' => 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=800&q=80'],
            ['name' => 'Atlas Utility Pant', 'category' => 'Bottoms', 'image' => 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=800&q=80'],
            ['name' => 'Sentinel Hi-Vis Parka', 'category' => 'Safety Wear', 'image' => 'https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?w=800&q=80'],
            ['name' => 'Forge Pro Coverall', 'category' => 'Workwear', 'image' => 'https://images.unsplash.com/photo-1520903920243-92d2a455b147?w=800&q=80'],
            ['name' => 'Organic Cotton Tee', 'category' => 'Eco Essentials', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&q=80'],
            ['name' => 'Regenerative Fleece', 'category' => 'Eco Essentials', 'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=800&q=80'],
            ['name' => 'Circuit Training Hoodie', 'category' => 'Windbreakers', 'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=800&q=80'],
            ['name' => 'Heritage Denim', 'category' => 'Bottoms', 'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21a32c6?w=800&q=80'],
        ];
    }

    /**
     * @return array<int, array{title: string, excerpt: string, category: string, image: string, date: string}>
     */
    private function articles(): array
    {
        return [
            [
                'title' => 'Designing the Next Generation of Low-Impact Outerwear',
                'excerpt' => 'How closed-loop finishing and renewable inputs are reshaping export-grade production.',
                'category' => 'Sustainability',
                'image' => 'https://images.unsplash.com/photo-1532998836053-cadfd31408f8?w=1200&q=80',
                'date' => 'Apr 2026',
            ],
            [
                'title' => 'Ethical Labor Systems at Industrial Scale',
                'excerpt' => 'Transparent workforce programs, living wages, and third-party verification across our campuses.',
                'category' => 'Ethical Manufacturing',
                'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5a15894?w=1200&q=80',
                'date' => 'Mar 2026',
            ],
            [
                'title' => 'Innovation Labs: Performance Meets Responsibility',
                'excerpt' => 'Material science partnerships delivering sportswear that performs without compromise.',
                'category' => 'Fashion Innovation',
                'image' => 'https://images.unsplash.com/photo-1556906781-9a412961c28c?w=1200&q=80',
                'date' => 'Feb 2026',
            ],
            [
                'title' => 'Posh Shop Group Expands LEED-Certified Footprint',
                'excerpt' => 'A milestone in our journey toward carbon-intelligent manufacturing for global partners.',
                'category' => 'Corporate News',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=1200&q=80',
                'date' => 'Jan 2026',
            ],
            [
                'title' => 'Export Compliance in a Changing Regulatory Landscape',
                'excerpt' => 'What international retailers should expect from vertically integrated partners in 2026.',
                'category' => 'Industry Insights',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1200&q=80',
                'date' => 'Dec 2025',
            ],
        ];
    }
}
