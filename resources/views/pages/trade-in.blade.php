@extends('layouts.app')
@section('title', 'Trade In Your Phone')
@section('content')

    {{-- Header --}}
    <section class="bg-carbon-950 py-16 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-volt-400/10 via-transparent to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <p class="text-volt-400 font-display font-semibold text-sm tracking-wider uppercase mb-3">Recycle & Save</p>
            <h1 class="font-display text-4xl md:text-5xl font-bold text-white tracking-tight">Trade In Your Phone</h1>
            <p class="text-carbon-400 mt-3 max-w-xl">Get instant credit toward your next device. We accept all brands and conditions — every phone has value.</p>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="font-display text-2xl font-bold tracking-tight mb-10">How It Works</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($steps as $step)
                <div class="relative">
                    <span class="font-display text-5xl font-bold text-carbon-100">{{ $step['num'] }}</span>
                    <h3 class="font-display text-lg font-bold mt-2">{{ $step['title'] }}</h3>
                    <p class="text-sm text-carbon-500 leading-relaxed mt-2">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Condition Tiers --}}
    <section class="bg-carbon-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-bold tracking-tight mb-3">What's Your Phone Worth?</h2>
            <p class="text-carbon-500 text-sm mb-10">Value depends on model, age, and condition. Here's a general guide.</p>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($tiers as $tier)
                    @php
                        $colorMap = [
                            'green' => 'border-emerald-400 bg-emerald-50',
                            'blue' => 'border-blue-400 bg-blue-50',
                            'yellow' => 'border-amber-400 bg-amber-50',
                            'gray' => 'border-carbon-300 bg-carbon-100',
                        ];
                        $dotMap = [
                            'green' => 'bg-emerald-400',
                            'blue' => 'bg-blue-400',
                            'yellow' => 'bg-amber-400',
                            'gray' => 'bg-carbon-400',
                        ];
                    @endphp
                    <div class="bg-white rounded-2xl p-6 border-2 {{ $colorMap[$tier['color']] ?? 'border-carbon-200' }}">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-3 h-3 rounded-full {{ $dotMap[$tier['color']] ?? 'bg-carbon-400' }}"></span>
                            <h3 class="font-display font-bold text-lg">{{ $tier['condition'] }}</h3>
                        </div>
                        <p class="text-sm text-carbon-500 leading-relaxed">{{ $tier['desc'] }}</p>
                        <p class="text-xs font-semibold text-carbon-700 mt-4 bg-carbon-50 rounded-lg px-3 py-2">{{ $tier['example'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Popular Trade-Ins --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="font-display text-2xl font-bold tracking-tight mb-8">Popular Trade-In Values</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($popular as $item)
                <div class="flex items-center justify-between bg-white rounded-xl px-5 py-4 border border-carbon-100 hover:border-carbon-200 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-carbon-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-carbon-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="text-sm font-medium">{{ $item['device'] }}</span>
                    </div>
                    <span class="font-display font-bold text-volt-400">{{ $item['value'] }}</span>
                </div>
            @endforeach
        </div>

        <p class="text-xs text-carbon-400 mt-6">Values shown are maximum for Excellent condition. Actual value determined after inspection. All values in AUD.</p>
    </section>

    {{-- CTA --}}
    <section class="bg-carbon-950 py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-display text-2xl md:text-3xl font-bold text-white tracking-tight">Ready to Trade?</h2>
            <p class="text-carbon-400 mt-3">Visit any of our Melbourne stores or start online. Bring your phone, walk out with credit.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mt-8">
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 bg-volt-400 hover:bg-volt-500 text-white font-semibold px-7 py-3.5 rounded-xl transition-all">
                    Shop New Phones
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-carbon-800 hover:bg-carbon-700 text-white font-semibold px-7 py-3.5 rounded-xl transition-all">
                    Find a Store
                </a>
            </div>
        </div>
    </section>

@endsection