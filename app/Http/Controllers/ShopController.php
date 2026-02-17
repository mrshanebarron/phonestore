<?php

namespace App\Http\Controllers;

class ShopController extends Controller
{
    private function products(): array
    {
        return [
            'iphone-16-pro' => [
                'name' => 'iPhone 16 Pro', 'brand' => 'Apple', 'brand_slug' => 'apple',
                'price' => '$1,899', 'price_from' => true,
                'tagline' => 'Built for Apple Intelligence',
                'desc' => 'iPhone 16 Pro features a Grade 5 titanium design with the A18 Pro chip, the most advanced chip ever in a smartphone. It delivers a huge leap in battery life, a 48MP Fusion camera with a new Camera Control button, and Apple Intelligence.',
                'display' => '6.3" Super Retina XDR, ProMotion 120Hz, Always-On',
                'chip' => 'A18 Pro with 6-core GPU',
                'camera' => '48MP Main + 48MP Ultra Wide + 12MP 5x Telephoto',
                'battery' => 'Up to 33 hours video playback',
                'storage' => ['128GB', '256GB', '512GB', '1TB'],
                'colors' => ['Desert Titanium', 'Natural Titanium', 'White Titanium', 'Black Titanium'],
                'tag' => 'Best Seller',
                'features' => ['Camera Control button', 'Action button', 'USB-C with USB 3', 'Ceramic Shield front', 'IP68 water resistance', 'Satellite SOS'],
            ],
            'iphone-16' => [
                'name' => 'iPhone 16', 'brand' => 'Apple', 'brand_slug' => 'apple',
                'price' => '$1,399', 'price_from' => true,
                'tagline' => 'A total powerhouse',
                'desc' => 'iPhone 16 features the A18 chip for faster performance and all-day battery life. The 48MP camera system takes stunning photos in any light.',
                'display' => '6.1" Super Retina XDR, Dynamic Island',
                'chip' => 'A18 with 5-core GPU',
                'camera' => '48MP Main + 12MP Ultra Wide',
                'battery' => 'Up to 22 hours video playback',
                'storage' => ['128GB', '256GB', '512GB'],
                'colors' => ['Black', 'White', 'Pink', 'Teal', 'Ultramarine'],
                'tag' => 'Popular',
                'features' => ['Camera Control button', 'Action button', 'USB-C', 'Ceramic Shield front', 'IP68 water resistance', 'MagSafe'],
            ],
            'samsung-galaxy-s25-ultra' => [
                'name' => 'Samsung Galaxy S25 Ultra', 'brand' => 'Samsung', 'brand_slug' => 'samsung',
                'price' => '$2,199', 'price_from' => true,
                'tagline' => 'The ultimate Galaxy experience',
                'desc' => 'Galaxy S25 Ultra pushes boundaries with the Snapdragon 8 Elite processor, a 200MP camera, built-in S Pen, and Galaxy AI features that transform how you communicate and create.',
                'display' => '6.9" Dynamic AMOLED 2X, 120Hz, 2600 nits',
                'chip' => 'Snapdragon 8 Elite for Galaxy',
                'camera' => '200MP Main + 50MP 5x Telephoto + 10MP 3x Telephoto + 12MP Ultra Wide',
                'battery' => '5,000 mAh, all-day battery',
                'storage' => ['256GB', '512GB', '1TB'],
                'colors' => ['Titanium Silverblue', 'Titanium Gray', 'Titanium Black', 'Titanium Whitesilver'],
                'tag' => 'New',
                'features' => ['Built-in S Pen', 'Galaxy AI', 'Titanium frame', 'Corning Gorilla Armor 2', 'IP68 water resistance', '45W fast charging'],
            ],
            'samsung-galaxy-s25' => [
                'name' => 'Samsung Galaxy S25', 'brand' => 'Samsung', 'brand_slug' => 'samsung',
                'price' => '$1,349', 'price_from' => true,
                'tagline' => 'Galaxy AI for everyone',
                'desc' => 'Galaxy S25 brings flagship Galaxy AI features in a compact, powerful form factor. Snapdragon 8 Elite processor, triple camera, and all-day battery.',
                'display' => '6.2" Dynamic AMOLED 2X, 120Hz',
                'chip' => 'Snapdragon 8 Elite for Galaxy',
                'camera' => '50MP Main + 12MP Ultra Wide + 10MP 3x Telephoto',
                'battery' => '4,000 mAh',
                'storage' => ['128GB', '256GB'],
                'colors' => ['Navy', 'Icy Blue', 'Silver Shadow', 'Mint'],
                'tag' => null,
                'features' => ['Galaxy AI', 'Circle to Search', 'Live Translate', 'IP68 water resistance', '25W fast charging'],
            ],
            'samsung-galaxy-z-fold-6' => [
                'name' => 'Samsung Galaxy Z Fold 6', 'brand' => 'Samsung', 'brand_slug' => 'samsung',
                'price' => '$2,749', 'price_from' => true,
                'tagline' => 'Unfold your world',
                'desc' => 'The slimmest, lightest Galaxy Z Fold ever. A full tablet experience that fits in your pocket, powered by Galaxy AI.',
                'display' => '7.6" Main + 6.3" Cover, Dynamic AMOLED 2X',
                'chip' => 'Snapdragon 8 Gen 3 for Galaxy',
                'camera' => '50MP Main + 12MP Ultra Wide + 10MP 3x Telephoto',
                'battery' => '4,400 mAh',
                'storage' => ['256GB', '512GB', '1TB'],
                'colors' => ['Silver Shadow', 'Pink', 'Navy'],
                'tag' => null,
                'features' => ['Foldable design', 'Flex Mode', 'Galaxy AI', 'IPX8 water resistance', 'Multi-window multitasking'],
            ],
            'google-pixel-9-pro' => [
                'name' => 'Google Pixel 9 Pro', 'brand' => 'Google', 'brand_slug' => 'google',
                'price' => '$1,549', 'price_from' => true,
                'tagline' => 'The best of Google AI',
                'desc' => 'Pixel 9 Pro brings the best of Google AI to a stunning phone. Tensor G4 chip, a pro-level triple camera, and 7 years of updates.',
                'display' => '6.3" Super Actua LTPO OLED, 120Hz, 3000 nits',
                'chip' => 'Google Tensor G4 with Titan M2 security',
                'camera' => '50MP Main + 48MP Ultra Wide + 48MP 5x Telephoto',
                'battery' => '4,700 mAh, 24+ hours',
                'storage' => ['128GB', '256GB', '512GB', '1TB'],
                'colors' => ['Obsidian', 'Porcelain', 'Hazel', 'Rose Quartz'],
                'tag' => null,
                'features' => ['Gemini AI built-in', 'Magic Eraser', 'Best Take', 'Circle to Search', '7 years of updates', 'IP68 water resistance'],
            ],
            'google-pixel-9' => [
                'name' => 'Google Pixel 9', 'brand' => 'Google', 'brand_slug' => 'google',
                'price' => '$1,099', 'price_from' => true,
                'tagline' => 'Helpful by nature',
                'desc' => 'The Pixel experience, refined. Tensor G4 chip, incredible camera, and the smartest phone you\'ve ever used.',
                'display' => '6.3" Actua OLED, 120Hz',
                'chip' => 'Google Tensor G4',
                'camera' => '50MP Main + 48MP Ultra Wide',
                'battery' => '4,700 mAh, 24+ hours',
                'storage' => ['128GB', '256GB'],
                'colors' => ['Obsidian', 'Porcelain', 'Wintergreen', 'Peony'],
                'tag' => 'Value Pick',
                'features' => ['Gemini AI', 'Magic Eraser', 'Circle to Search', '7 years of updates', 'IP68 water resistance'],
            ],
            'oneplus-13' => [
                'name' => 'OnePlus 13', 'brand' => 'OnePlus', 'brand_slug' => 'oneplus',
                'price' => '$1,299', 'price_from' => false,
                'tagline' => 'Never settle',
                'desc' => 'OnePlus 13 with Snapdragon 8 Elite, Hasselblad cameras, and 100W superfast charging. Flagship performance at an unbeatable price.',
                'display' => '6.82" 2K LTPO AMOLED, 120Hz, 4500 nits',
                'chip' => 'Snapdragon 8 Elite',
                'camera' => '50MP Main (LYT-808) + 50MP Ultra Wide + 50MP 3x Telephoto',
                'battery' => '6,000 mAh, 100W SUPERVOOC',
                'storage' => ['256GB', '512GB'],
                'colors' => ['Midnight Ocean', 'Black Eclipse', 'Arctic Dawn'],
                'tag' => 'Value Pick',
                'features' => ['Hasselblad camera', '100W fast charging', '6000mAh battery', 'Aqua Touch 2.0', 'IP69 water resistance', 'Alert Slider'],
            ],
        ];
    }

    public function index()
    {
        $products = $this->products();
        $brands = ['All', 'Apple', 'Samsung', 'Google', 'OnePlus'];

        return view('shop.index', compact('products', 'brands'));
    }

    public function show(string $slug)
    {
        $products = $this->products();

        if (!isset($products[$slug])) {
            abort(404);
        }

        $product = $products[$slug];
        $product['slug'] = $slug;

        $related = collect($products)->except($slug)->where('brand', $product['brand'])->take(2)->all();
        if (count($related) < 2) {
            $related = collect($products)->except($slug)->take(2)->all();
        }

        return view('shop.show', compact('product', 'related'));
    }

    public function brand(string $slug)
    {
        $brandMap = [
            'apple' => 'Apple',
            'samsung' => 'Samsung',
            'google' => 'Google',
            'oneplus' => 'OnePlus',
        ];

        if (!isset($brandMap[$slug])) {
            abort(404);
        }

        $brandName = $brandMap[$slug];
        $products = collect($this->products())->filter(fn($p) => $p['brand'] === $brandName)->all();

        return view('shop.brand', compact('brandName', 'slug', 'products'));
    }
}
