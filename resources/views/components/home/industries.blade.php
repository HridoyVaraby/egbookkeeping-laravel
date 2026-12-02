@props(['showHeader' => true])

<section id="industries" class="py-16 bg-gray-50 scroll-mt-20">
    <div class="container mx-auto px-4">
        <!-- Header -->
        @if($showHeader)
        <div class="text-center mb-12 animate-on-scroll">
            <h2 class="text-3xl md:text-4xl font-bold mb-2 font-display">
                Who We <span class="text-eg-accent">Serve</span>
            </h2>
            <p class="text-[18px] leading-[26px] font-semibold font-sans text-[#1F2937] max-w-2xl mx-auto mb-2">
                Specialised Bookkeeping Solutions for UK &amp; US Businesses
            </p>
            <p class="text-[18px] leading-[26px] font-sans text-[#4B5563] max-w-2xl mx-auto">
                Every business has unique financial requirements. Our bookkeeping services are tailored to your industry, business structure and reporting needs.
            </p>
        </div>
        @endif

        <!-- Industry Cards -->
        <div class="grid md:grid-cols-2 gap-8">
            @php
                $industries = [
                    [
                        'image' => asset('images/service-icons/monthly-bookkeeping.png'),
                        'imageAlt' => 'UK Sole Traders Bookkeeping',
                        'title' => '🇬🇧 UK Sole Traders',
                        'description' => 'Reliable monthly bookkeeping, digital record keeping, income and expense tracking, bank reconciliations and Making Tax Digital preparation support.',
                        'linkText' => 'Explore Sole Trader Bookkeeping',
                        'link' => route('services.sole-trader-uk'),
                    ],
                    [
                        'image' => asset('images/about-hero.jpg'),
                        'imageAlt' => 'UK Landlords and Property Investors Bookkeeping',
                        'title' => '🇬🇧 UK Landlords & Property Investors',
                        'description' => 'Rental income tracking, property expense categorisation, property financial reporting, reconciliations, cash flow monitoring and MTD bookkeeping support.',
                        'linkText' => 'Explore Landlord Bookkeeping',
                        'link' => route('services.landlord-uk'),
                    ],
                    [
                        'image' => asset('images/service-icons/Real-Estate.png'),
                        'imageAlt' => 'US Real Estate Investors Bookkeeping',
                        'title' => '🇺🇸 US Real Estate Investors',
                        'description' => 'Property-specific bookkeeping, rental income and expense tracking, mortgage and escrow reconciliations, financial reporting and Schedule E preparation support.',
                        'linkText' => 'Explore Real Estate Bookkeeping',
                        'link' => route('services.real-estate'),
                    ],
                    [
                        'image' => asset('images/service-icons/Legal.png'),
                        'imageAlt' => 'US Law Firms and Solo Practitioners Bookkeeping',
                        'title' => '🇺🇸 US Law Firms & Solo Practitioners',
                        'description' => 'Specialised legal bookkeeping, IOLTA and trust account reconciliation support, client retainer tracking, operating account management and monthly financial reporting.',
                        'linkText' => 'Explore Law Firm Bookkeeping',
                        'link' => route('services.law-firm'),
                    ],
                ];
            @endphp

            @foreach($industries as $industry)
                <div class="h-full flex flex-col bg-white rounded-xl p-10 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1 animate-on-scroll delay-{{ ($loop->index + 1) * 100 }}">
                    <div class="flex flex-col items-center text-center h-full">
                        <!-- Icon / Image -->
                        <div class="w-20 h-20 rounded-full border-2 border-eg-accent bg-white overflow-hidden flex items-center justify-center mb-6">
                            <img src="{{ $industry['image'] }}" alt="{{ $industry['imageAlt'] }}" class="w-full h-full object-cover" loading="lazy" width="80" height="80" />
                        </div>

                        <!-- Title -->
                        <h3 class="text-[24px] leading-[26px] font-semibold text-[#1F2937] mb-5 font-display">
                            {{ $industry['title'] }}
                        </h3>

                        <!-- Description -->
                        <p class="text-[16px] leading-[26px] font-normal font-sans text-[#4B5563] mb-6">
                            {{ $industry['description'] }}
                        </p>

                        <!-- Link -->
                        <div class="mt-auto pt-2">
                            <a href="{{ $industry['link'] }}" class="inline-flex items-center text-[16px] font-semibold text-eg-accent hover:underline">
                                {{ $industry['linkText'] }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="text-center text-[16px] leading-[26px] font-sans text-[#4B5563] max-w-3xl mx-auto mt-10">
            We also provide professional bookkeeping and outsourced accounting services for small businesses, startups and growing enterprises <a href="{{ route('industries') }}" class="font-semibold text-eg-heading hover:text-eg-accent hover:underline">across various industries</a>.
        </p>
    </div>
</section>
