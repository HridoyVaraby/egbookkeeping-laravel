@props(['showHeader' => true])
@php
    $services = [
        [
            'icon' => asset('images/service-icons/monthly-bookkeeping.png'),
            'title' => 'Monthly Bookkeeping',
            'description' => 'Accurate transaction categorisation, reconciliations and monthly financial reporting tailored to your business requirements.',
            'includes' => [
                'Accurate transaction categorisation',
                'Monthly bank & credit card reconciliations',
                'Monthly financial reporting (P&L, balance sheet, cash flow)',
                'QuickBooks Online & Xero expertise included',
            ],
        ],
        [
            'icon' => asset('images/service-icons/Catch-Up-Clean-Up.png'),
            'title' => 'Catch-Up & Clean-Up Bookkeeping',
            'description' => 'Bring outdated, incomplete or disorganised financial records up to date with professional bookkeeping cleanup support.',
            'includes' => [
                'Bring outdated or incomplete records up to date',
                'Full account reconciliation (banks, credit cards, PayPal, etc.)',
                'Fix errors, duplicates, and missing entries',
                'Clean, accurate financials ready for tax time',
            ],
        ],
        [
            'icon' => asset('images/service-icons/tax-removebg-preview.webp'),
            'title' => 'Making Tax Digital (MTD) Support',
            'description' => 'Digital record keeping, reconciliations and quarterly reporting preparation for UK sole traders and landlords.',
            'includes' => [
                'Digital record keeping for UK sole traders & landlords',
                'Income and expense tracking',
                'Bank reconciliations in QuickBooks & Xero',
                'Quarterly reporting preparation',
            ],
        ],
        [
            'icon' => asset('images/service-icons/Real-Estate.png'),
            'title' => 'Rental Property & Real Estate Bookkeeping',
            'description' => 'Track rental income, property expenses, mortgage transactions and property-level financial performance.',
            'includes' => [
                'Accurate tracking of rental income & property expenses',
                'Categorisation by property or unit',
                'Reconciliation of bank, mortgage, and escrow accounts',
                'UK MTD & US Schedule E reporting support',
            ],
        ],
        [
            'icon' => asset('images/service-icons/Legal.png'),
            'title' => 'Legal Bookkeeping',
            'description' => 'Specialised bookkeeping for US law firms and solo practitioners, including IOLTA reconciliation support and client retainer tracking.',
            'includes' => [
                'IOLTA & trust account reconciliation support',
                'Client retainer tracking',
                'Operating account management',
                'Monthly financial reporting (P&L, balance sheet, trust ledgers)',
            ],
        ],
        [
            'icon' => asset('images/service-icons/monthly-bookkeeping.png'),
            'title' => 'Outsourced Accounting',
            'description' => 'Accounts payable, accounts receivable, month-end closing and ongoing accounting support.',
            'includes' => [
                'Accounts payable & accounts receivable management',
                'Month-end closing support',
                'Ongoing accounting & reconciliations',
                'Consistent financial visibility for growing businesses',
            ],
        ],
        [
            'icon' => asset('images/service-icons/Catch-Up-Clean-Up.png'),
            'title' => 'Financial Reporting & Cash Flow Management',
            'description' => 'Understand your financial performance through clear financial statements, cash flow monitoring and management reports.',
            'includes' => [
                'Clear profit & loss and balance sheet statements',
                'Cash flow monitoring & visibility',
                'Management reports for informed decision-making',
                'Consistent reconciliations',
            ],
        ],
        [
            'icon' => asset('images/service-icons/Payroll-removebg-preview.webp'),
            'title' => 'Payroll & Tax Preparation Support',
            'description' => 'Payroll accounting, reconciliations, organised financial records and coordination with your accountant or tax professional.',
            'includes' => [
                'Payroll accounting & reconciliations',
                'Organised financial records for tax season',
                'Coordination with your accountant, CPA or authorised tax agent',
                'Year-end reporting support',
            ],
        ],
    ];
@endphp

<section class="py-16 md:py-20 bg-white">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        @if($showHeader)
        <div class="text-center mb-12 animate-on-scroll">
            <h2 class="text-3xl md:text-4xl font-bold mb-2 font-display">
                Our <span class="text-eg-accent">Services</span>
            </h2>
            <p class="text-[18px] leading-[26px] font-sans text-eg-body">Let's Simplify Your Bookkeeping Together</p>
        </div>
        @endif

        <!-- Services Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
                <div class="flex flex-col h-full bg-white rounded-xl p-10 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-gray-100 transition-all duration-300 hover:shadow-lg animate-on-scroll delay-{{ ($loop->index % 4 + 1) * 100 }}">
                    <!-- Icon -->
                    <div class="mb-6 flex justify-start">
                        <!-- Outer white circle with border -->
                        <div class="w-[90px] h-[90px] rounded-full border border-[#FFE4DC] bg-white flex items-center justify-center shadow-sm">
                            <!-- Inner solid yellow circle with the image -->
                            <div class="w-[72px] h-[72px] bg-eg-primary rounded-full flex items-center justify-center">
                                <img src="{{ $service['icon'] }}" alt="{{ $service['title'] }} service icon" class="w-11 h-11 object-contain" loading="lazy" width="44" height="44" />
                            </div>
                        </div>
                    </div>

                    <!-- Title -->
                    <h3 class="text-[24px] leading-[26px] font-semibold text-[#1F2937] mb-5 font-display">{{ $service['title'] }}</h3>

                    <!-- Description -->
                    <p class="text-[16px] leading-[26px] font-normal font-sans text-[#4B5563] mb-6">{{ $service['description'] }}</p>

                    <!-- Ideal For -->
                    @if(isset($service['idealFor']))
                        <div class="mb-6">
                            <p class="text-[16px] leading-[26px] font-semibold font-sans text-[#1F2937] mb-3">Ideal for:</p>
                            <p class="text-[16px] leading-[26px] font-normal font-sans text-[#4B5563]">{{ $service['idealFor'] }}</p>
                        </div>
                    @endif

                    <!-- Features -->
                    <div class="mb-8">
                        <p class="text-[16px] leading-[26px] font-semibold font-sans text-[#1F2937] mb-4">
                            @if(str_contains($service['title'], 'Real Estate'))
                                What You Get:
                            @elseif(str_contains($service['title'], 'Tax'))
                                What We Offer:
                            @else
                                What's Included:
                            @endif
                        </p>
                        <ul class="space-y-2">
                            @foreach($service['includes'] as $item)
                                <li class="flex items-start text-[16px] leading-[26px] font-normal font-sans text-[#4B5563]">
                                    <div class="bg-[#71B55E] rounded-sm w-[18px] h-[18px] flex items-center justify-center shrink-0 mr-3 mt-[4px]">
                                        <i data-lucide="check" class="w-3 h-3 text-white" stroke-width="3"></i>
                                    </div>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- CTA Text -->
                    @if(isset($service['cta']))
                        <div class="mt-auto pt-6 flex items-start">
                            <!-- Optional icon based on index could go here, omitting to keep strictly to data -->
                            <p class="text-[16px] leading-[26px] font-sans text-[#4B5563]">
                                @php
                                    $ctaStr = $service['cta'];
                                    // Use strong for first sentence if matches a question or dash
                                    $ctaFormatted = preg_replace('/^([^?\-]+[?\-])\s*/', '<strong class="text-[#1F2937]">$1</strong> ', $ctaStr);
                                @endphp
                                {!! $ctaFormatted === $ctaStr ? '<strong class="text-[#1F2937]">'.e($ctaStr).'</strong>' : Purifier::clean($ctaFormatted) !!}
                            </p>
                        </div>
                    @endif

                    <!-- CTA Button Text -->
                    @if(isset($service['ctaButton']))
                        <p class="text-[16px] leading-[26px] text-eg-accent font-semibold mt-4">
                            {{ $service['ctaButton'] }}
                        </p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
