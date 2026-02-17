<?php

namespace App\Http\Controllers;

class ContentController extends Controller
{
    public function deals()
    {
        $offers = [
            ['title' => 'Trade In & Save Up to $800', 'desc' => 'Trade in your current phone and get instant credit toward any new device. The better the condition, the bigger the savings.', 'badge' => 'Most Popular', 'link' => route('trade-in')],
            ['title' => 'Bundle & Save 15%', 'desc' => 'Buy any phone with a case and screen protector and save 15% on accessories. Mix and match any brand.', 'badge' => null, 'link' => route('shop.index')],
            ['title' => 'Student Discount — 10% Off', 'desc' => 'Valid student ID gets you 10% off all accessories, cases, and chargers. Available in-store and online.', 'badge' => null, 'link' => '#'],
            ['title' => 'Free Next-Day Delivery', 'desc' => 'Orders over $100 ship free with next-business-day delivery to metro areas. Standard shipping free on all orders.', 'badge' => null, 'link' => route('shop.index')],
            ['title' => 'Price Match Guarantee', 'desc' => 'Found it cheaper at an authorized Australian retailer? We\'ll match the price and beat it by 5%. Terms apply.', 'badge' => 'Guarantee', 'link' => '#'],
            ['title' => 'Refer a Friend — $50 Each', 'desc' => 'Refer a friend who makes a purchase over $500. You both get a $50 store credit. No limit on referrals.', 'badge' => null, 'link' => '#'],
        ];

        return view('pages.deals', compact('offers'));
    }

    public function tradeIn()
    {
        $tiers = [
            ['condition' => 'Excellent', 'desc' => 'No scratches, fully functional, battery health above 80%', 'example' => 'iPhone 15 Pro: up to $800', 'color' => 'green'],
            ['condition' => 'Good', 'desc' => 'Minor wear, fully functional, no screen cracks', 'example' => 'iPhone 15 Pro: up to $600', 'color' => 'blue'],
            ['condition' => 'Fair', 'desc' => 'Visible wear, minor issues, screen intact', 'example' => 'iPhone 15 Pro: up to $350', 'color' => 'yellow'],
            ['condition' => 'Damaged', 'desc' => 'Cracked screen, significant damage, may not power on', 'example' => 'iPhone 15 Pro: up to $100', 'color' => 'gray'],
        ];

        $steps = [
            ['num' => '01', 'title' => 'Get a Quote', 'desc' => 'Select your phone model and condition for an instant estimate.'],
            ['num' => '02', 'title' => 'Ship It Free', 'desc' => 'We\'ll send you a prepaid shipping label. Pack and post.'],
            ['num' => '03', 'title' => 'Get Paid', 'desc' => 'Once inspected, your credit is applied instantly. Use it on any purchase.'],
        ];

        $popular = [
            ['device' => 'iPhone 15 Pro Max', 'value' => 'Up to $900'],
            ['device' => 'iPhone 15 Pro', 'value' => 'Up to $800'],
            ['device' => 'Samsung Galaxy S24 Ultra', 'value' => 'Up to $750'],
            ['device' => 'iPhone 15', 'value' => 'Up to $550'],
            ['device' => 'Samsung Galaxy S24', 'value' => 'Up to $450'],
            ['device' => 'Google Pixel 8 Pro', 'value' => 'Up to $400'],
        ];

        return view('pages.trade-in', compact('tiers', 'steps', 'popular'));
    }

    public function about()
    {
        $stats = [
            ['value' => '50,000+', 'label' => 'Phones Sold'],
            ['value' => '4.9★', 'label' => 'Customer Rating'],
            ['value' => '2018', 'label' => 'Founded'],
            ['value' => '3', 'label' => 'Melbourne Stores'],
        ];

        $values = [
            ['title' => 'Honest Pricing', 'desc' => 'We don\'t play the RRP game. Our prices are competitive from day one, with a price match guarantee to prove it.'],
            ['title' => 'Expert Advice', 'desc' => 'Our staff are genuine tech enthusiasts, not commission salespeople. We help you find the right phone, not the most expensive one.'],
            ['title' => 'Sustainability', 'desc' => 'Our trade-in program keeps phones out of landfill. We refurbish what we can and responsibly recycle the rest.'],
            ['title' => 'After-Sale Support', 'desc' => 'Questions after purchase? We\'re here. Walk into any store or reach us online for setup help, troubleshooting, or advice.'],
        ];

        return view('pages.about', compact('stats', 'values'));
    }

    public function contact()
    {
        $stores = [
            ['name' => 'Melbourne CBD', 'address' => '180 Bourke Street, Melbourne VIC 3000', 'hours' => 'Mon–Sat 9am–6pm, Sun 10am–5pm', 'phone' => '(03) 9000 1234'],
            ['name' => 'Chadstone', 'address' => 'Chadstone Shopping Centre, Level 1, VIC 3148', 'hours' => 'Mon–Sun 9am–9pm', 'phone' => '(03) 9000 5678'],
            ['name' => 'Doncaster', 'address' => 'Westfield Doncaster, Shop 234, VIC 3108', 'hours' => 'Mon–Sun 9am–5:30pm, Thu 9am–9pm', 'phone' => '(03) 9000 9012'],
        ];

        return view('pages.contact', compact('stores'));
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function terms()
    {
        return view('pages.terms');
    }
}
