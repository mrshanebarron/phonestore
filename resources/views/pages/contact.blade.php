@extends('layouts.app')
@section('title', 'Contact & Stores')
@section('content')

    {{-- Header --}}
    <section class="bg-carbon-950 py-16 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-volt-400/5 via-transparent to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <p class="text-volt-400 font-display font-semibold text-sm tracking-wider uppercase mb-3">Find Us</p>
            <h1 class="font-display text-4xl md:text-5xl font-bold text-white tracking-tight">Our Stores</h1>
            <p class="text-carbon-400 mt-3">Three locations across Melbourne. Walk-ins always welcome — no appointment needed.</p>
        </div>
    </section>

    {{-- Store Cards --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($stores as $store)
                <div class="bg-white rounded-2xl p-8 border border-carbon-100 hover:border-carbon-200 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-xl bg-carbon-950 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-volt-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="font-display text-xl font-bold">{{ $store['name'] }}</h3>
                    <div class="mt-4 space-y-3 text-sm text-carbon-500">
                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-carbon-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <span>{{ $store['address'] }}</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-carbon-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $store['hours'] }}</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-carbon-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $store['phone'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Contact Form --}}
    <section class="bg-carbon-50 py-16">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-bold tracking-tight mb-2">Send Us a Message</h2>
            <p class="text-sm text-carbon-500 mb-8">We reply to all enquiries within one business day.</p>

            <form class="space-y-5">
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-carbon-500 uppercase tracking-wider mb-1.5">Name</label>
                        <input type="text" class="w-full bg-white border border-carbon-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-volt-400 focus:ring-1 focus:ring-volt-400 transition-all" placeholder="Your name">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-carbon-500 uppercase tracking-wider mb-1.5">Email</label>
                        <input type="email" class="w-full bg-white border border-carbon-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-volt-400 focus:ring-1 focus:ring-volt-400 transition-all" placeholder="you@email.com">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-carbon-500 uppercase tracking-wider mb-1.5">Topic</label>
                    <select class="w-full bg-white border border-carbon-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-volt-400 focus:ring-1 focus:ring-volt-400 transition-all text-carbon-500">
                        <option>General Enquiry</option>
                        <option>Product Question</option>
                        <option>Trade-In Quote</option>
                        <option>Warranty / Returns</option>
                        <option>Wholesale / Business</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-carbon-500 uppercase tracking-wider mb-1.5">Message</label>
                    <textarea rows="5" class="w-full bg-white border border-carbon-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-volt-400 focus:ring-1 focus:ring-volt-400 transition-all resize-none" placeholder="How can we help?"></textarea>
                </div>
                <button type="submit" class="w-full sm:w-auto bg-carbon-900 hover:bg-carbon-800 text-white font-semibold px-8 py-3.5 rounded-xl transition-all">
                    Send Message
                </button>
            </form>
        </div>
    </section>

    {{-- Info --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid sm:grid-cols-3 gap-8 text-center text-sm text-carbon-500">
            <div>
                <p class="font-semibold text-carbon-900">Email</p>
                <p class="mt-0.5">hello@pixelandsignal.com.au</p>
            </div>
            <div>
                <p class="font-semibold text-carbon-900">General Line</p>
                <p class="mt-0.5">(03) 9000 0000</p>
            </div>
            <div>
                <p class="font-semibold text-carbon-900">ABN</p>
                <p class="mt-0.5">12 345 678 901</p>
            </div>
        </div>
    </section>

@endsection