<x-layouts.app 
    title="Benefits of Outsourced Bookkeeping"
    description="Save time, organise financial records and improve cash flow visibility with professional outsourced bookkeeping and cloud accounting support."
>
    {{-- Page Hero --}}
    @php
        $breadcrumbs = [
            ['label' => 'Home', 'path' => route('home')],
            ['label' => 'Benefits', 'path' => '/benefits'],
        ];

        $benefits = [
            [
                'icon' => 'dollar-sign',
                'title' => 'Save Time & Reduce Administrative Costs',
                'description' => 'Reduce the time spent managing financial records and avoid unnecessary administrative workload through flexible outsourced bookkeeping support.',
            ],
            [
                'icon' => 'trending-up',
                'title' => 'Make Better Business Decisions',
                'description' => 'Access reliable financial information, clear reports and meaningful insights to support informed business decisions.',
            ],
            [
                'icon' => 'file-text',
                'title' => 'Improve Financial Visibility',
                'description' => 'Understand income, expenses, outstanding balances and cash flow through consistently maintained financial records.',
            ],
            [
                'icon' => 'target',
                'title' => 'Accurate & Organised Records',
                'description' => 'Reduce bookkeeping errors and inconsistencies through systematic transaction review, categorisation and reconciliation.',
            ],
            [
                'icon' => 'pie-chart',
                'title' => 'Meaningful Financial Reporting',
                'description' => 'Gain a clearer understanding of business and property performance through timely financial statements and management reports.',
            ],
            [
                'icon' => 'zap',
                'title' => 'Technology-Enabled Efficiency',
                'description' => 'Simplify accounting workflows using cloud accounting software and AI-assisted productivity tools supported by professional human review.',
            ],
        ];
    @endphp

    <x-ui.page-hero 
        title='Why Choose <span class="text-eg-accent italic">EG Bookkeeping LLC?</span>'
        description="Accurate bookkeeping is more than recording transactions. It provides the financial foundation for informed decisions, effective cash flow management and sustainable business growth."
        :breadcrumbs="$breadcrumbs"
    />

    <div class="py-12">
        <section id="benefits" class="scroll-mt-20 bg-[linear-gradient(180deg,_#f8fbff_0%,_#ffffff_100%)] py-16">
            <div class="container mx-auto px-4">
                <!-- Header -->
                <div class="text-center mb-12 max-w-3xl mx-auto">
                    <p class="text-[18px] leading-[26px] font-sans text-[#4B5563]">
                        Our combination of professional accounting experience, industry knowledge and cloud accounting technology helps UK and US businesses maintain dependable financial records while reducing administrative pressure.
                    </p>
                </div>

                <!-- Benefits Grid -->
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($benefits as $benefit)
                        <div class="h-full rounded-[26px] border border-slate-100 bg-white p-10 shadow-[0_16px_40px_rgba(15,23,42,0.06)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_24px_60px_rgba(15,23,42,0.1)]">
                            <div class="flex gap-6">
                                <!-- Icon -->
                                <div class="flex-shrink-0">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFF4E4] shadow-sm">
                                        <i data-lucide="{{ $benefit['icon'] }}" class="w-6 h-6 text-eg-accent" stroke-width="2"></i>
                                    </div>
                                </div>

                                <!-- Content -->
                                <div>
                                    <h3 class="text-[24px] leading-[26px] font-semibold text-[#1F2937] mb-4 font-display">
                                        {{ $benefit['title'] }}
                                    </h3>
                                    <p class="text-[16px] leading-[26px] font-normal font-sans text-[#4B5563]">
                                        {{ $benefit['description'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
    
    <x-home.cta />
</x-layouts.app>
