<x-layouts.app 
    title="Affordable UK & US Bookkeeping Service Pricing"
    description="Explore affordable bookkeeping packages for UK sole traders, landlords, US real estate investors and law firms. Get a personalised quotation."
>
    {{-- Page Hero --}}
    @php
        $breadcrumbs = [
            ['label' => 'Home', 'path' => route('home')],
            ['label' => 'Pricing', 'path' => route('pricing')],
        ];

        $ukPricingPackages = [
            [
                'title' => 'Sole Trader Bookkeeping',
                'description' => 'Income and expense tracking, digital records and routine reconciliations.',
                'price' => '£49',
                'landingUrl' => route('services.sole-trader-uk'),
                'landingLabel' => 'Explore UK Sole Trader Bookkeeping',
            ],
            [
                'title' => 'Landlord Bookkeeping',
                'description' => 'Rental income, property expenses and property bookkeeping.',
                'price' => '£59',
                'landingUrl' => route('services.landlord-uk'),
                'landingLabel' => 'Explore UK Landlord Bookkeeping',
            ],
            [
                'title' => 'MTD Bookkeeping Package',
                'description' => 'Digital bookkeeping and quarterly MTD reporting preparation.',
                'price' => '£89',
                'landingUrl' => route('services.mtd-support'),
                'landingLabel' => 'Explore MTD Bookkeeping Support',
            ],
            [
                'title' => 'Multi-Property Portfolio Bookkeeping',
                'description' => 'Property-level reporting and more complex rental portfolios.',
                'price' => '£149',
                'landingUrl' => route('services.landlord-uk'),
                'landingLabel' => 'Explore UK Landlord Bookkeeping',
            ],
        ];

        $pricingData = [
            [
                'id' => 'catchup',
                'title' => 'Catch-Up & Clean-Up Bookkeeping',
                'subtitle' => 'Bring your books back on track with expert support.',
                'bgColor' => 'bg-eg-heading',
                'plans' => [
                    ['name' => 'Basic Catch-Up & Clean-Up', 'description' => 'Up to 100 transactions per month'],
                    ['name' => 'Standard Catch-Up & Clean-Up', 'description' => 'Up to 300 transactions per month'],
                    ['name' => 'Premium Catch-Up & Clean-Up', 'description' => 'Up to 400 transactions per month'],
                ],
                'pricing' => 'Starting from $100 up to $1,500 — based on the number of transactions and complexity of your records.',
                'customPricing' => 'Custom Pricing – Available upon request.',
                'buttonText' => 'Book Now',
            ],
            [
                'id' => 'monthly',
                'title' => 'Monthly Bookkeeping',
                'bgColor' => 'bg-eg-heading',
                'plans' => [
                    ['name' => 'Startup Business', 'price' => '$199/Month', 'description' => 'Up to 100 transactions per month'],
                    ['name' => 'Small Business', 'price' => '$399/Month', 'description' => 'Up to 200 transactions per month'],
                    ['name' => 'Small Business Plus', 'price' => '$499/Month', 'description' => 'Up to 300 transactions per month'],
                    ['name' => 'Small Business Advanced', 'price' => '$599/Month', 'description' => 'Up to 400 transactions per month'],
                ],
                'customPricing' => 'Custom Pricing - Available upon request',
                'buttonText' => 'Book Now',
            ],
            [
                'id' => 'realestate',
                'title' => 'Monthly Real Estate Bookkeeping',
                'bgColor' => 'bg-eg-heading',
                'plans' => [
                    ['name' => 'Startup Business', 'price' => '$249/Month', 'description' => 'Up to 100 transactions per month'],
                    ['name' => 'Small Business', 'price' => '$449/Month', 'description' => 'Up to 200 transactions per month'],
                    ['name' => 'Small Business Plus', 'price' => '$649/Month', 'description' => 'Up to 300 transactions per month'],
                    ['name' => 'Small Business Advanced', 'price' => '$849/Month', 'description' => 'Up to 400 transactions per month'],
                ],
                'customPricing' => 'Custom Pricing - Available upon request',
                'buttonText' => 'Book Now',
                'landingUrl' => route('services.real-estate'),
                'landingLabel' => 'Explore US Real Estate Bookkeeping',
            ],
            [
                'id' => 'legal',
                'title' => 'Monthly Legal Bookkeeping',
                'bgColor' => 'bg-eg-heading',
                'plans' => [
                    ['name' => 'Basic Plan (Solo Practitioners)', 'price' => '$325/Month', 'description' => 'Up to 1 trust account (IOLTA), monthly reconciliation.'],
                    ['name' => 'Standard Plan (Small Law Firms)', 'price' => '$875/Month', 'description' => 'Up to 3 trust accounts (IOLTA), 3-way reconciliation.'],
                    ['name' => 'Premium Plan (Mid-sized Law Firms)', 'price' => '$1525/Month', 'description' => 'Up to 5 trust accounts (IOLTA), weekly reconciliations.'],
                ],
                'customPricing' => 'Custom Pricing - Available upon request',
                'buttonText' => 'Book Now',
                'landingUrl' => route('services.law-firm'),
                'landingLabel' => 'Explore US Law Firm Bookkeeping',
            ],
            [
                'id' => 'payroll',
                'title' => 'Payroll Services',
                'bgColor' => 'bg-eg-heading',
                'customOnly' => true,
                'customTitle' => 'Custom Pricing Based on Your Needs',
                'customDescription' => "Every business is unique. Let's discuss your payroll requirements and provide a custom quote that fits you best.",
                'contactNote' => '📞 Contact us today for a free consultation.',
                'buttonText' => 'Contact Now',
            ],
            [
                'id' => 'tax',
                'title' => 'U.S. Tax Services',
                'bgColor' => 'bg-eg-heading',
                'customOnly' => true,
                'customTitle' => 'Custom Pricing for Every Tax Situation',
                'customDescription' => "Every tax profile is different. Let's review your needs and provide a personalized quote that's fair and transparent.",
                'contactNote' => '📞 Contact us today for a free consultation.',
                'buttonText' => 'Contact Now',
            ],
        ];
    @endphp

    <x-ui.page-hero 
        title='Affordable &amp; <span class="text-eg-accent italic">Transparent</span> Bookkeeping Pricing'
        description="Flexible bookkeeping packages for UK and US businesses."
        :breadcrumbs="$breadcrumbs"
    />

    {{-- Pricing Intro --}}
    <section class="py-12 md:py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto space-y-4">
                <p class="text-eg-body text-[16px] leading-[26px]">
                    Our pricing is tailored to your business size, transaction volume, number of bank accounts or properties, bookkeeping complexity and reporting requirements.
                </p>
                <p class="text-eg-body text-[16px] leading-[26px]">
                    Choose from our monthly bookkeeping packages or contact us for a personalised quotation.
                </p>
                <p class="text-eg-heading text-[16px] font-semibold leading-[26px] pt-1">
                    We believe in transparent pricing, reliable service and long-term client relationships.
                </p>
            </div>
        </div>
    </section>

    {{-- UK Bookkeeping & MTD Packages (6.2) --}}
    <section class="py-16 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 max-w-2xl mx-auto space-y-3">
                <span class="inline-flex items-center rounded-full border border-[#E7EEF7] bg-[#F8FBFF] px-4 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-eg-heading">
                    United Kingdom
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-[#1F2937] font-display">
                    🇬🇧 UK Bookkeeping &amp; MTD Packages
                </h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 items-stretch">
                @foreach($ukPricingPackages as $pkg)
                    @php
                        $ukCardClasses = $loop->index % 2 == 1 
                            ? 'border-[#F6E7C6] bg-gradient-to-b from-white to-[#fff9ef]' 
                            : 'border-[#E7EEF7] bg-gradient-to-b from-white to-[#f8fbff]';
                    @endphp
                    <div class="group rounded-[24px] border {{ $ukCardClasses }} shadow-[0_12px_28px_rgba(15,23,42,0.06)] overflow-hidden flex flex-col h-full hover:-translate-y-1 hover:shadow-[0_18px_36px_rgba(15,23,42,0.1)] transition-all duration-300">
                        {{-- Header --}}
                        <div class="px-6 pt-7 pb-5 text-center border-b border-gray-100 min-h-[96px] flex items-center justify-center">
                            <h3 class="text-[20px] leading-[27px] font-semibold text-[#1F2937] font-display">{{ $pkg['title'] }}</h3>
                        </div>

                        {{-- Body --}}
                        <div class="p-6 md:p-7 flex-grow flex flex-col">
                            <p class="text-[15px] leading-[24px] font-normal text-[#4B5563] mb-8 text-center">
                                {{ $pkg['description'] }}
                            </p>

                            <div class="mt-auto space-y-6">
                                <div class="rounded-2xl bg-white/80 border border-gray-100 py-4 px-4 text-center">
                                    <span class="block text-xs font-semibold uppercase tracking-wider text-[#6B7280]">From</span>
                                    <span class="block text-4xl font-bold text-[#1F2937] font-display my-1">{{ $pkg['price'] }}</span>
                                    <span class="block text-sm text-[#4B5563]">per month</span>
                                </div>

                                <x-ui.button 
                                    href="{{ route('contact') }}" 
                                    class="w-full justify-center py-3 h-auto font-semibold"
                                >
                                    Book Now
                                </x-ui.button>
                                @if(!empty($pkg['landingUrl']))
                                    <a href="{{ $pkg['landingUrl'] }}" class="block text-center text-sm font-semibold text-eg-heading hover:text-eg-accent transition-colors">
                                        {{ $pkg['landingLabel'] }} →
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 max-w-3xl mx-auto rounded-xl border border-gray-100 bg-[#F8FAFC] px-6 py-4 text-center">
                <p class="text-sm leading-relaxed text-[#4B5563]">
                    Transaction limits, property limits, software fees, applicable taxes and exact deliverables to be confirmed at onboarding.
                </p>
            </div>
        </div>
    </section>

    {{-- US Bookkeeping Packages (6.3) --}}
    <section class="py-16 md:py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 max-w-2xl mx-auto space-y-3">
                <span class="inline-flex items-center rounded-full border border-[#F6E7C6] bg-[#FFF9EF] px-4 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-eg-accent">
                    United States
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-[#1F2937] font-display">
                    🇺🇸 US Bookkeeping Packages
                </h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">
                @foreach($pricingData as $category)
                    @php
                        $cardClasses = $loop->index % 2 == 1 
                            ? 'border-[#F6E7C6] bg-gradient-to-b from-white to-[#fff9ef]' 
                            : 'border-[#E7EEF7] bg-gradient-to-b from-white to-[#f8fbff]';
                    @endphp
                    <div class="group rounded-[24px] border {{ $cardClasses }} shadow-[0_12px_28px_rgba(15,23,42,0.06)] overflow-hidden flex flex-col h-full hover:-translate-y-1 hover:shadow-[0_18px_36px_rgba(15,23,42,0.1)] transition-all duration-300">
                        {{-- Header --}}
                        <div class="px-6 pt-7 pb-5 text-center border-b border-gray-100 min-h-[88px] flex items-center justify-center">
                            <h3 class="text-[22px] leading-[28px] font-semibold text-[#1F2937] font-display">{{ $category['title'] }}</h3>
                        </div>

                        {{-- Body --}}
                        <div class="p-7 md:p-8 flex-grow flex flex-col">
                            @if(isset($category['subtitle']))
                                <p class="text-[15px] leading-[24px] font-normal text-[#4B5563] mb-6 text-center italic">
                                    "{{ $category['subtitle'] }}"
                                </p>
                            @endif

                            @if(isset($category['customOnly']) && $category['customOnly'])
                                <div class="flex-grow flex flex-col justify-between space-y-6 mb-6">
                                    <div class="space-y-4">
                                        <h4 class="text-[18px] leading-[26px] font-semibold text-[#1F2937] font-display">{{ $category['customTitle'] }}</h4>
                                        <p class="text-[15px] leading-[25px] font-normal text-[#4B5563]">{{ $category['customDescription'] }}</p>
                                    </div>
                                    @if(isset($category['contactNote']))
                                        <div class="rounded-xl bg-white/85 border border-gray-200/80 p-4">
                                            <p class="text-[15px] leading-[24px] text-[#1F2937] font-semibold">{{ $category['contactNote'] }}</p>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <ul class="space-y-4 mb-6">
                                    @foreach($category['plans'] as $plan)
                                        <li class="flex items-start gap-3 pb-3 border-b border-gray-100/80 last:border-b-0 last:pb-0">
                                            <div class="flex-shrink-0 mt-1">
                                                <i data-lucide="check-circle-2" class="w-5 h-5 text-eg-accent"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-1">
                                                    <p class="text-[#1F2937] font-semibold text-[15px] leading-[24px]">{{ $plan['name'] }}</p>
                                                    @if(isset($plan['price']))
                                                        <span class="inline-flex items-center rounded-full bg-[#EEF6FF] px-2.5 py-0.5 text-xs font-bold text-eg-heading whitespace-nowrap">
                                                            {{ $plan['price'] }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <p class="text-[#4B5563] font-normal text-[14px] leading-[22px] mt-0.5">{{ $plan['description'] }}</p>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <div class="mt-auto pt-6 border-t border-gray-100 space-y-4">
                                @if(isset($category['pricing']))
                                    <div class="p-4 bg-white/85 rounded-xl border border-gray-200/70">
                                        <p class="text-[#4B5563] font-normal text-[14px] leading-[22px] italic">
                                            {{ $category['pricing'] }}
                                        </p>
                                    </div>
                                @endif

                                @if(isset($category['customPricing']))
                                    <p class="text-[15px] leading-[24px] text-eg-accent font-semibold text-center">
                                        {{ $category['customPricing'] }}
                                    </p>
                                @endif

                                <x-ui.button 
                                    href="{{ route('contact') }}" 
                                    class="w-full justify-center py-3 h-auto font-semibold"
                                >
                                    {{ $category['buttonText'] }}
                                </x-ui.button>
                                @if(!empty($category['landingUrl']))
                                    <a href="{{ $category['landingUrl'] }}" class="block text-center text-sm font-semibold text-eg-heading hover:text-eg-accent transition-colors">
                                        {{ $category['landingLabel'] }} →
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pricing Disclaimer (6.4) --}}
            <div class="mt-14 max-w-4xl mx-auto p-6 md:p-8 bg-white rounded-2xl border border-gray-200/80 shadow-sm text-center">
                <p class="text-sm leading-relaxed text-[#4B5563]">
                    All prices are indicative starting prices. Final fees depend on the agreed scope of work, transaction volume, number of bank accounts or properties, record complexity and reporting requirements. Accounting software subscriptions, additional services and applicable taxes may be charged separately where agreed.
                </p>
            </div>
        </div>
    </section>

    {{-- WARNING: pricing_notice_content is sanitized via Setting model accessor. Do not use {!! !!} elsewhere. --}}
    {{-- Dynamic Pricing Notice Section --}}
    @php
        $pricingNoticeEnabled = \App\Models\Setting::where('key', 'pricing_notice_enabled')->first()?->value === '1';
        $pricingNoticeContent = \App\Models\Setting::where('key', 'pricing_notice_content')->first()?->value;
    @endphp

    @if($pricingNoticeEnabled && !empty(trim(strip_tags($pricingNoticeContent))))
        <section class="py-16 md:py-20 bg-white border-t border-gray-100">
            <div class="container mx-auto px-4 text-left">
                <h2 class="text-3xl font-bold font-display text-[#1F2937] mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center border border-blue-100">
                        <i data-lucide="sparkles" class="w-5 h-5 text-blue-600"></i>
                    </span>
                    Pricing Notice
                </h2>
                <div class="p-8 bg-[#F8FAFC] rounded-2xl relative overflow-hidden">
                    {{-- Soft background accent --}}
                    <div class="absolute top-0 right-0 p-12 opacity-5 pointer-events-none">
                        <i data-lucide="info" class="w-32 h-32 text-blue-600"></i>
                    </div>
                    <div class="relative z-10 prose prose-lg max-w-none text-[#4B5563]
                        prose-headings:font-display prose-headings:font-bold prose-headings:text-[#1F2937]
                        prose-h2:text-2xl prose-h2:mb-4 prose-h2:mt-8
                        prose-p:leading-relaxed prose-p:mb-4
                        prose-strong:text-[#1F2937] prose-strong:font-bold
                        prose-ul:list-disc prose-ul:ml-6 prose-li:mb-2 text-left">
                        {!! $pricingNoticeContent !!}  {{-- Sanitized via Setting model accessor --}}
                    </div>
                </div>
            </div>
        </section>
    @endif



    {{-- CTA --}}
    <x-home.cta />
</x-layouts.app>
