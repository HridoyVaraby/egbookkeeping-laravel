<x-layouts.app 
    title="Bookkeeping for Landlords, Real Estate & Law Firms"
    description="Specialised bookkeeping for UK sole traders and landlords, US real estate investors, law firms and solo practitioners. Request a free consultation."
>
    {{-- Page Hero --}}
    @php
        $breadcrumbs = [
            ['label' => 'Home', 'path' => route('home')],
            ['label' => 'Industries', 'path' => route('industries')],
        ];

        $calendlyUrl = 'https://calendly.com/md-reazul-haque/30min';

        $industries = [
            [
                'id' => 'sole-traders',
                'number' => '01',
                'image' => asset('images/service-icons/monthly-bookkeeping.png'),
                'imageAlt' => 'UK Sole Traders Bookkeeping',
                'title' => 'Bookkeeping Services for UK Sole Traders',
                'intro' => [
                    'Running your own business requires time, focus and reliable financial information. Managing invoices, expenses, bank transactions and digital records can become increasingly time-consuming.',
                    'We provide affordable and dependable remote bookkeeping support for UK sole traders, freelancers, consultants, contractors and self-employed professionals.',
                ],
                'items' => [
                    'Monthly income and expense recording',
                    'Sales invoice and supplier expense tracking',
                    'Bank and credit card reconciliations',
                    'Digital financial record keeping',
                    'QuickBooks Online and Xero bookkeeping',
                    'Making Tax Digital preparation support',
                    'Quarterly reporting preparation',
                    'Profit and loss reporting',
                    'Year-end bookkeeping preparation',
                ],
                'closing' => 'Focus on your business while we help keep your financial records organised.',
                'ctaText' => 'Book a Free Sole Trader Bookkeeping Consultation',
                'landingUrl' => route('services.sole-trader-uk'),
                'landingLabel' => 'Explore UK Sole Trader Bookkeeping Services',
            ],
            [
                'id' => 'landlords',
                'number' => '02',
                'image' => asset('images/about-hero.jpg'),
                'imageAlt' => 'UK Landlords and Property Investors Bookkeeping',
                'title' => 'Bookkeeping Services for UK Landlords & Property Investors',
                'intro' => [
                    'Managing rental properties requires more than collecting rent. Landlords need reliable records of rental income, maintenance expenses, mortgage transactions, property costs and financial performance.',
                    'We provide tailored bookkeeping support for individual landlords, buy-to-let investors and multi-property portfolios.',
                ],
                'items' => [
                    'Rental income recording',
                    'Property expense categorisation',
                    'Mortgage interest and loan transaction tracking',
                    'Repairs and maintenance expense accounting',
                    'Letting and property management fee tracking',
                    'Property-specific financial reporting',
                    'Bank account reconciliations',
                    'Rental cash flow monitoring',
                    'Making Tax Digital bookkeeping preparation',
                    'Year-end records for your accountant',
                ],
                'closing' => 'Understand the financial performance of your rental properties through accurate and organised bookkeeping.',
                'ctaText' => 'Book a Free Landlord Bookkeeping Consultation',
                'landingUrl' => route('services.landlord-uk'),
                'landingLabel' => 'Explore UK Landlord Bookkeeping Services',
            ],
            [
                'id' => 'real-estate',
                'number' => '03',
                'image' => asset('images/service-icons/Real-Estate.png'),
                'imageAlt' => 'US Real Estate Investors Bookkeeping',
                'title' => 'Bookkeeping Services for US Real Estate Investors',
                'intro' => [
                    'Reliable bookkeeping is essential for understanding rental profitability, monitoring cash flow and making informed property investment decisions.',
                    'EG Bookkeeping LLC supports US real estate investors, rental property owners, buy-and-hold investors and property management businesses with specialised remote bookkeeping services.',
                ],
                'items' => [
                    'Property-specific income and expense tracking',
                    'Rental income reconciliation',
                    'Mortgage principal and interest allocation',
                    'Escrow reconciliation support',
                    'Property acquisition and capital expenditure records',
                    'Security deposit accounting',
                    'Property management statement reconciliation',
                    'Property-level profit and loss reporting',
                    'Monthly financial statements',
                    'QuickBooks Online cleanup',
                    'Year-end bookkeeping and Schedule E preparation support',
                ],
                'closing' => 'Gain better financial visibility across your real estate investments and maintain organised records for your CPA.',
                'ctaText' => 'Book a Free Real Estate Bookkeeping Consultation',
                'landingUrl' => route('services.real-estate'),
                'landingLabel' => 'Explore US Real Estate Bookkeeping Services',
            ],
            [
                'id' => 'law-firms',
                'number' => '04',
                'image' => asset('images/service-icons/Legal.png'),
                'imageAlt' => 'US Law Firms and Solo Practitioners Bookkeeping',
                'title' => 'Bookkeeping Services for US Law Firms & Solo Practitioners',
                'intro' => [
                    'Attorneys should be able to focus on their clients and legal practice without spending unnecessary time managing bookkeeping.',
                    'We provide specialised legal bookkeeping support designed for solo practitioners, small law firms and growing legal practices.',
                ],
                'items' => [
                    'Operating account bookkeeping',
                    'IOLTA and trust account reconciliation support',
                    'Three-way reconciliation support',
                    'Client retainer and ledger tracking',
                    'Legal fee income recording',
                    'Client-related expense categorisation',
                    'Accounts payable and receivable management',
                    'Payroll accounting support',
                    'Monthly financial reporting',
                    'Historical bookkeeping cleanup',
                    'Coordination with your accountant or CPA',
                ],
                'closing' => 'Our objective is to help legal professionals maintain accurate, transparent and well-organised financial records.',
                'ctaText' => 'Book a Free Law Firm Bookkeeping Consultation',
                'landingUrl' => route('services.law-firm'),
                'landingLabel' => 'Explore US Law Firm Bookkeeping Services',
            ],
        ];
    @endphp

    <x-ui.page-hero 
        title="Specialised Bookkeeping Services for Your Industry"
        description="Every business has different financial management and reporting requirements."
        :breadcrumbs="$breadcrumbs"
    />

    {{-- Intro --}}
    <section class="py-12 md:py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center space-y-4 text-[16px] leading-[26px] font-sans text-[#4B5563]">
                <p>
                    EG Bookkeeping LLC delivers tailored bookkeeping and outsourced accounting solutions to sole traders, landlords, real estate investors and legal professionals across the United Kingdom and United States.
                </p>
                <p>
                    Our industry-focused approach helps you maintain accurate records, improve financial visibility and reduce the administrative burden of bookkeeping.
                </p>
            </div>
        </div>
    </section>

    {{-- Industry Cards Grid --}}
    <section class="py-16 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
                @foreach($industries as $industry)
                    <article
                        id="{{ $industry['id'] }}"
                        class="scroll-mt-24 flex flex-col h-full bg-white rounded-2xl p-8 md:p-10 shadow-[0_12px_28px_rgba(15,23,42,0.06)] border border-gray-100 hover:shadow-[0_18px_36px_rgba(15,23,42,0.1)] transition-all duration-300 animate-on-scroll"
                    >
                        <div class="flex flex-col sm:flex-row sm:items-center gap-5 mb-6">
                            <div class="w-20 h-20 rounded-full border-2 border-eg-accent bg-white overflow-hidden flex items-center justify-center shrink-0">
                                <img src="{{ $industry['image'] }}" alt="{{ $industry['imageAlt'] }}" class="w-full h-full object-cover" loading="lazy" width="80" height="80" />
                            </div>
                            <div>
                                <span class="inline-block text-xs font-bold uppercase tracking-[0.22em] text-eg-accent mb-1.5">Industry {{ $industry['number'] }}</span>
                                <h2 class="text-2xl font-bold text-[#1F2937] font-display leading-snug">
                                    {{ $industry['title'] }}
                                </h2>
                            </div>
                        </div>

                        <div class="space-y-3 mb-6 text-[16px] leading-[26px] font-normal font-sans text-[#4B5563]">
                            @foreach($industry['intro'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>

                        <div class="mb-8">
                            <p class="text-[16px] leading-[26px] font-semibold font-sans text-[#1F2937] mb-4">
                                How We Help
                            </p>
                            <ul class="grid sm:grid-cols-2 gap-x-6 gap-y-3">
                                @foreach($industry['items'] as $item)
                                    <li class="flex items-start text-[15px] leading-[24px] font-normal font-sans text-[#4B5563]">
                                        <div class="bg-[#71B55E] rounded-sm w-[18px] h-[18px] flex items-center justify-center shrink-0 mr-3 mt-[3px]">
                                            <i data-lucide="check" class="w-3 h-3 text-white" stroke-width="3"></i>
                                        </div>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-auto pt-6 border-t border-gray-100 space-y-5">
                            <p class="text-[16px] leading-[26px] font-normal font-sans text-[#4B5563]">
                                {{ $industry['closing'] }}
                            </p>

                            <div class="flex flex-col items-start gap-3">
                                <x-ui.button
                                    href="{{ $calendlyUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    data-track="calendly-click"
                                    size="lg"
                                    class="bg-eg-button hover:bg-eg-primary text-white font-semibold whitespace-normal text-center h-auto py-3 px-6"
                                >
                                    {{ $industry['ctaText'] }}
                                </x-ui.button>
                                <a href="{{ $industry['landingUrl'] }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-eg-heading hover:text-eg-accent transition-colors pt-1">
                                    {{ $industry['landingLabel'] }}
                                    <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Additional Customers --}}
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center space-y-4">
                <h2 class="text-2xl md:text-3xl font-bold text-[#1F2937] font-display">
                    Small Businesses &amp; Startups
                </h2>
                <p class="text-[16px] leading-[26px] font-normal font-sans text-[#4B5563]">
                    We also provide reliable monthly bookkeeping, cleanup, financial reporting and outsourced accounting support for small businesses, startups, professional service firms and growing enterprises across various industries.
                </p>
            </div>
        </div>
    </section>

    <x-home.cta />
</x-layouts.app>
