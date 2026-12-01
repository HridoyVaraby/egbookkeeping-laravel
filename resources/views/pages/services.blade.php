<x-layouts.app 
    title="Remote Bookkeeping & Outsourced Accounting Services"
    description="Reliable remote bookkeeping, MTD support, rental property accounting, legal bookkeeping, cleanup and outsourced accounting for UK and US businesses."
>
    {{-- Page Hero --}}
    @php
        $breadcrumbs = [
            ['label' => 'Home', 'path' => route('home')],
            ['label' => 'Services', 'path' => route('services')],
        ];

        $calendlyUrl = 'https://calendly.com/md-reazul-haque/30min';

        $serviceSections = [
            [
                'id' => 'monthly-bookkeeping',
                'icon' => asset('images/service-icons/monthly-bookkeeping.png'),
                'title' => 'Monthly Bookkeeping Services',
                'intro' => [
                    'Keep your financial records accurate, organised and up to date with our professional monthly bookkeeping services.',
                ],
                'listHeading' => 'Our services include:',
                'items' => [
                    'Transaction recording and categorisation',
                    'Bank and credit card reconciliations',
                    'Income and expense tracking',
                    'Accounts payable and accounts receivable',
                    'General ledger maintenance',
                    'Month-end closing',
                    'Profit and loss statements',
                    'Balance sheet preparation',
                    'Cash flow monitoring',
                    'Monthly financial reporting',
                ],
                'closing' => 'Our services are tailored to your business size, transaction volume and reporting requirements.',
                'ctaText' => 'Request a Monthly Bookkeeping Quote',
            ],
            [
                'id' => 'catch-up-clean-up',
                'icon' => asset('images/service-icons/Catch-Up-Clean-Up.png'),
                'title' => 'Catch-Up & Clean-Up Bookkeeping',
                'intro' => [
                    'Falling behind on your bookkeeping can make financial reporting, cash flow management and year-end preparation difficult.',
                    'We help businesses restore order to their financial records through systematic review, correction and reconciliation.',
                ],
                'listHeading' => 'Our services include:',
                'items' => [
                    'Historical transaction recording',
                    'Review of incorrect transaction categorisation',
                    'Bank and credit card reconciliation',
                    'Identification of duplicate or missing transactions',
                    'Review of outstanding receivables and payables',
                    'Opening balance review',
                    'General ledger cleanup',
                    'Preparation of updated financial reports',
                ],
                'closing' => 'We work with you to establish a reliable bookkeeping foundation and maintain accurate records going forward.',
                'ctaText' => 'Get Your Books Back on Track',
            ],
            [
                'id' => 'uk-mtd-support',
                'icon' => asset('images/service-icons/tax-removebg-preview.webp'),
                'title' => 'UK Bookkeeping & Making Tax Digital Support',
                'intro' => [
                    'Professional bookkeeping services for UK sole traders, self-employed professionals, landlords and property investors.',
                    'We help you transition from manual or spreadsheet-based records to organised digital bookkeeping using suitable cloud accounting software.',
                ],
                'listHeading' => 'Our services include:',
                'items' => [
                    'Digital bookkeeping and financial record maintenance',
                    'Sole trader income and expense categorisation',
                    'Rental income and property expense accounting',
                    'Bank and credit card reconciliations',
                    'QuickBooks Online and Xero bookkeeping',
                    'Quarterly MTD reporting preparation',
                    'Historical bookkeeping cleanup',
                    'Year-end bookkeeping preparation',
                    'Financial summaries and management reporting',
                    'Coordination with your accountant or authorised tax agent',
                ],
                'closing' => 'Our objective is to simplify your bookkeeping, improve financial visibility and help you prepare for applicable Making Tax Digital requirements.',
                'ctaText' => 'Book a Free MTD Bookkeeping Consultation',
            ],
            [
                'id' => 'real-estate-bookkeeping',
                'icon' => asset('images/service-icons/Real-Estate.png'),
                'title' => 'Real Estate & Rental Property Bookkeeping',
                'intro' => [
                    'Specialised bookkeeping services for UK landlords, US real estate investors, rental property owners and property management businesses.',
                    'We help you maintain a clear understanding of the financial performance of your individual properties and overall property portfolio.',
                ],
                'listHeading' => 'Our services include:',
                'items' => [
                    'Rental income tracking',
                    'Property expense categorisation',
                    'Property-specific bookkeeping',
                    'Mortgage and loan transaction accounting',
                    'Principal and interest allocation',
                    'Escrow account reconciliation where applicable',
                    'Security deposit tracking',
                    'Property management fee accounting',
                    'Repairs and maintenance expense tracking',
                    'Capital expenditure records',
                    'Property-level profit and loss reporting',
                    'Rental cash flow monitoring',
                    'Year-end records for your accountant or CPA',
                ],
                'closing' => 'For UK landlords, we also provide MTD bookkeeping preparation support. For US rental property owners, we help organise financial records for Schedule E preparation where applicable.',
                'ctaText' => 'Request a Real Estate Bookkeeping Consultation',
            ],
            [
                'id' => 'legal-bookkeeping',
                'icon' => asset('images/service-icons/Legal.png'),
                'title' => 'Legal Bookkeeping for US Law Firms & Solo Practitioners',
                'intro' => [
                    'Law firms require accurate financial records, organised client fund tracking and reliable reconciliation procedures.',
                    'EG Bookkeeping LLC provides specialised bookkeeping support tailored to solo attorneys, small law firms and growing legal practices.',
                ],
                'listHeading' => 'Our services include:',
                'items' => [
                    'Operating account bookkeeping',
                    'IOLTA and trust account reconciliation support',
                    'Three-way trust account reconciliation support',
                    'Client ledger and retainer tracking',
                    'Legal fee income categorisation',
                    'Client-related expense tracking',
                    'Accounts payable and accounts receivable',
                    'Bank and credit card reconciliations',
                    'Payroll accounting support',
                    'Month-end closing',
                    'Financial statements and management reporting',
                    'QuickBooks Online bookkeeping cleanup',
                    'Coordination with your accountant or CPA',
                ],
                'closing' => 'Our approach supports accurate bookkeeping and transparent financial records in accordance with the agreed scope of services and applicable state-specific requirements.',
                'ctaText' => 'Book a Free Law Firm Bookkeeping Consultation',
            ],
            [
                'id' => 'outsourced-accounting',
                'icon' => asset('images/service-icons/monthly-bookkeeping.png'),
                'title' => 'Outsourced Accounting & Financial Reporting',
                'intro' => [
                    'Gain a clearer understanding of your business finances without maintaining a full-time in-house accounting department.',
                ],
                'listHeading' => 'Our outsourced accounting services include:',
                'items' => [
                    'Accounts payable and accounts receivable management',
                    'General ledger maintenance',
                    'Month-end and year-end closing support',
                    'Profit and loss statements',
                    'Balance sheet preparation',
                    'Cash flow monitoring',
                    'Budget preparation and monitoring',
                    'Financial analysis and management reporting',
                    'Accounting process improvement',
                    'Internal control and workflow support',
                ],
                'closing' => 'Our services help business owners access reliable financial information and make informed operational decisions.',
                'ctaText' => 'Discuss Your Outsourced Accounting Requirements',
            ],
            [
                'id' => 'payroll-tax-support',
                'icon' => asset('images/service-icons/Payroll-removebg-preview.webp'),
                'title' => 'Payroll Accounting & Tax Preparation Support',
                'intro' => [
                    'Maintain organised payroll and financial records with dependable accounting support.',
                ],
                'listHeading' => 'Our services include:',
                'items' => [
                    'Payroll transaction recording',
                    'Payroll account reconciliation',
                    'Payroll liability tracking',
                    'Employee-related expense categorisation',
                    'Year-end bookkeeping preparation',
                    'Financial documentation for accountants and tax professionals',
                    'Coordination with your payroll provider, accountant or CPA',
                ],
                'closing' => 'We help ensure your bookkeeping records are organised and available for financial reporting and tax preparation.',
                'ctaText' => 'Request a Personalised Quote',
            ],
        ];
    @endphp

    <x-ui.page-hero 
        title="Professional Bookkeeping & Outsourced Accounting Services"
        description="Reliable, flexible and technology-enabled bookkeeping solutions for UK and US businesses."
        :breadcrumbs="$breadcrumbs"
    />

    {{-- Intro --}}
    <section class="py-12 md:py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center space-y-4 text-[16px] leading-[26px] font-sans text-[#4B5563]">
                <p>
                    EG Bookkeeping LLC provides tailored bookkeeping and outsourced accounting services to UK sole traders, landlords, US real estate investors, law firms, solo practitioners and small businesses.
                </p>
                <p>
                    Whether you need monthly bookkeeping, historical cleanup, digital record keeping, MTD preparation or financial reporting, we help you maintain accurate and organised financial records.
                </p>
            </div>
        </div>
    </section>

    {{-- Service Sections --}}
    @foreach($serviceSections as $service)
        <section id="{{ $service['id'] }}" class="py-16 md:py-20 bg-white scroll-mt-20">
            <div class="container mx-auto px-4">
                <div class="max-w-5xl mx-auto bg-white rounded-xl p-8 md:p-12 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-gray-100 animate-on-scroll">
                    <div class="flex flex-col md:flex-row md:items-center gap-6 mb-6">
                        <div class="w-[90px] h-[90px] rounded-full border border-[#FFE4DC] bg-white flex items-center justify-center shadow-sm shrink-0">
                            <div class="w-[72px] h-[72px] bg-eg-primary rounded-full flex items-center justify-center">
                                <img src="{{ $service['icon'] }}" alt="{{ $service['title'] }} service icon" class="w-11 h-11 object-contain" loading="lazy" width="44" height="44" />
                            </div>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold text-[#1F2937] font-display">
                            {{ $service['title'] }}
                        </h2>
                    </div>

                    <div class="space-y-4 mb-8 text-[16px] leading-[26px] font-normal font-sans text-[#4B5563]">
                        @foreach($service['intro'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="mb-8">
                        <p class="text-[16px] leading-[26px] font-semibold font-sans text-[#1F2937] mb-4">
                            {{ $service['listHeading'] }}
                        </p>
                        <ul class="grid sm:grid-cols-2 gap-x-8 gap-y-3">
                            @foreach($service['items'] as $item)
                                <li class="flex items-start text-[16px] leading-[26px] font-normal font-sans text-[#4B5563]">
                                    <div class="bg-[#71B55E] rounded-sm w-[18px] h-[18px] flex items-center justify-center shrink-0 mr-3 mt-[4px]">
                                        <i data-lucide="check" class="w-3 h-3 text-white" stroke-width="3"></i>
                                    </div>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <p class="text-[16px] leading-[26px] font-normal font-sans text-[#4B5563] mb-6">
                        {{ $service['closing'] }}
                    </p>

                    <div>
                        <x-ui.button
                            href="{{ $calendlyUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            size="lg"
                            class="bg-eg-button hover:bg-eg-primary text-white font-semibold"
                        >
                            {{ $service['ctaText'] }}
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    {{-- CTA --}}
    <x-home.cta />
</x-layouts.app>
