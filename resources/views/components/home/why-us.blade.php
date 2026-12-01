@php
    $reasons = [
        [
            'icon' => 'award',
            'title' => '20+ Years of Accounting & Finance Experience',
            'description' => 'Extensive professional experience, including senior finance leadership across manufacturing and service industries.',
        ],
        [
            'icon' => 'badge-check',
            'title' => 'Certified Cloud Accounting Expertise',
            'description' => 'QuickBooks Online Advanced Certified ProAdvisor, Xero Certified Advisor and Wave ProAdvisor.',
        ],
        [
            'icon' => 'building-2',
            'title' => 'Industry-Specific Bookkeeping',
            'description' => 'Specialised services for UK sole traders, landlords, US real estate investors and legal practices.',
        ],
        [
            'icon' => 'dollar-sign',
            'title' => 'Affordable & Transparent Pricing',
            'description' => 'Flexible bookkeeping packages tailored to your transaction volume, business size and reporting requirements.',
        ],
        [
            'icon' => 'settings',
            'title' => 'Technology with Human Accountability',
            'description' => 'Cloud accounting and AI-assisted productivity tools supported by professional human review and verification.',
        ],
        [
            'icon' => 'shield-check',
            'title' => 'Confidentiality & Professional Integrity',
            'description' => 'Responsible financial data management, clear communication and a commitment to protecting client information.',
        ],
        [
            'icon' => 'file-text',
            'title' => 'Reliable Financial Reporting',
            'description' => 'Consistent reconciliations and meaningful financial reports to support informed business decisions.',
        ],
    ];
@endphp

<section class="bg-white py-16">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12 max-w-3xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold mb-2 font-display">
                Why Choose <span class="text-eg-accent">EG Bookkeeping LLC?</span>
            </h2>
            <p class="text-[18px] leading-[26px] font-sans text-eg-body">
                We go beyond numbers to deliver tailored, reliable, and precise bookkeeping 
                solutions. Discover why businesses trust us to manage their finances with confidence 
                and care.
            </p>
        </div>

        <!-- Cards Grid -->
        <div class="grid gap-6 md:grid-cols-3">
            @foreach($reasons as $index => $reason)
                @php
                    $cardClasses = $index % 2 == 1 
                        ? 'border-[#F6E7C6] bg-gradient-to-b from-white to-[#fff9ef]' 
                        : 'border-[#E7EEF7] bg-gradient-to-b from-white to-[#f8fbff]';
                    $iconClasses = $index % 2 == 1 
                        ? 'bg-[#FFF4E4] text-[#EBA927]' 
                        : 'bg-[#EEF6FF] text-[#2374b7]';
                @endphp
                <div class="group flex flex-col h-full rounded-[24px] border {{ $cardClasses }} p-10 shadow-[0_12px_28px_rgba(15,23,42,0.06)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_36px_rgba(15,23,42,0.1)]">
                    <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-2xl {{ $iconClasses }}">
                        <i data-lucide="{{ $reason['icon'] }}" class="h-7 w-7" stroke-width="2"></i>
                    </div>
                    <h3 class="text-[24px] leading-[26px] text-eg-heading font-semibold mb-5 font-display">
                        {{ $reason['title'] }}
                    </h3>
                    <p class="text-[16px] leading-[26px] font-normal font-sans text-eg-body">
                        {{ $reason['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
