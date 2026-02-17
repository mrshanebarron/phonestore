<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $hero = [
            'title' => 'iPhone 16 Pro',
            'subtitle' => 'Titanium. A18 Pro. Camera Control.',
            'price' => 'From $1,899',
            'slug' => 'iphone-16-pro',
        ];

        $featured = [
            ['slug' => 'samsung-galaxy-s25-ultra', 'name' => 'Samsung Galaxy S25 Ultra', 'brand' => 'Samsung', 'price' => '$2,199', 'tag' => 'New', 'color' => '#1E40AF'],
            ['slug' => 'google-pixel-9-pro', 'name' => 'Google Pixel 9 Pro', 'brand' => 'Google', 'price' => '$1,549', 'tag' => null, 'color' => '#059669'],
            ['slug' => 'iphone-16', 'name' => 'iPhone 16', 'brand' => 'Apple', 'price' => '$1,399', 'tag' => 'Popular', 'color' => '#6366F1'],
            ['slug' => 'samsung-galaxy-z-fold-6', 'name' => 'Galaxy Z Fold 6', 'brand' => 'Samsung', 'price' => '$2,749', 'tag' => null, 'color' => '#DC2626'],
        ];

        $brands = [
            ['slug' => 'apple', 'name' => 'Apple', 'count' => 6],
            ['slug' => 'samsung', 'name' => 'Samsung', 'count' => 8],
            ['slug' => 'google', 'name' => 'Google', 'count' => 4],
            ['slug' => 'oneplus', 'name' => 'OnePlus', 'count' => 3],
        ];

        $deals = [
            ['title' => 'Trade & Save', 'desc' => 'Get up to $800 off when you trade in your old phone', 'cta' => 'Learn More', 'link' => route('trade-in')],
            ['title' => 'Free Shipping', 'desc' => 'On all orders over $100 — Australia-wide', 'cta' => 'Shop Now', 'link' => route('shop.index')],
            ['title' => 'Student Discount', 'desc' => '10% off with valid student ID on all accessories', 'cta' => 'View Deals', 'link' => route('deals')],
        ];

        return view('pages.home', compact('hero', 'featured', 'brands', 'deals'));
    }
}
