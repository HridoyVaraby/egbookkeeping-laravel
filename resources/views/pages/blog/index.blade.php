<x-layouts.app
    title="Bookkeeping Tips, MTD & Accounting Resources"
    description="Explore practical bookkeeping guides, Making Tax Digital updates, landlord accounting, real estate bookkeeping and legal accounting tips."
    keywords="bookkeeping blog, small business advice, tax tips, financial management, QuickBooks tips, Xero tips"
>
    <x-ui.page-hero
        title="Bookkeeping Resources, Tools &amp; Practical Tips"
        :breadcrumbs="[['label' => 'Home', 'path' => '/'], ['label' => 'Blog', 'path' => '/blog']]"
    />

    {{-- Intro (STEP 09.1) --}}
    <section class="bg-gray-50 pb-16 -mt-10">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center space-y-4 text-lg text-eg-body">
                <p>
                    Explore practical bookkeeping guides, financial management insights and cloud accounting tips for UK sole traders, landlords, US real estate investors, law firms and small businesses.
                </p>
                <p>
                    Our resources are designed to help business owners understand bookkeeping, maintain organised financial records and make informed financial decisions.
                </p>
            </div>
        </div>
    </section>

    <x-blog.list :posts="$posts" />

    {{-- Free Bookkeeping Resources (STEP 17) --}}
    @php
        $freeResources = [
            [
                'icon' => 'file-spreadsheet',
                'title' => 'UK Sole Trader Income & Expense Tracker',
                'description' => 'Free Excel bookkeeping template for self-employed professionals.',
            ],
            [
                'icon' => 'building-2',
                'title' => 'UK Landlord Rental Income & Expense Tracker',
                'description' => 'Track rental income, property costs and cash flow.',
            ],
            [
                'icon' => 'check-square',
                'title' => 'Making Tax Digital Readiness Checklist',
                'description' => 'Practical guide for sole traders and landlords preparing for MTD.',
            ],
            [
                'icon' => 'home',
                'title' => 'US Real Estate Investor Bookkeeping Template',
                'description' => 'Property-level income, expenses and cash flow tracking.',
            ],
            [
                'icon' => 'scale',
                'title' => 'Law Firm Monthly Bookkeeping Checklist',
                'description' => 'Operating accounts, client funds, reconciliations and month-end review.',
            ],
        ];
    @endphp
    <section id="free-resources" class="py-16 md:py-20 bg-gray-50 scroll-mt-20">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-12 space-y-3">
                <span class="inline-flex items-center rounded-full border border-[#FFD9C9] bg-white px-4 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-eg-accent shadow-sm">
                    Free Downloads
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-[#1F2937] font-display">
                    Free Bookkeeping Resources
                </h2>
                <p class="text-[16px] leading-[26px] text-[#4B5563]">
                    Practical templates and checklists from EG Bookkeeping LLC — free to download.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">
                @foreach($freeResources as $index => $resource)
                    <div class="flex flex-col h-full rounded-[24px] border {{ $index % 2 === 1 ? 'border-[#F6E7C6] bg-gradient-to-b from-white to-[#fff9ef]' : 'border-[#E7EEF7] bg-gradient-to-b from-white to-[#f8fbff]' }} p-8 shadow-[0_12px_28px_rgba(15,23,42,0.06)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_36px_rgba(15,23,42,0.1)]">
                        <div class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFF4E4] text-eg-accent">
                            <i data-lucide="{{ $resource['icon'] }}" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-[20px] leading-[26px] font-semibold text-[#1F2937] font-display mb-3">
                            {{ $resource['title'] }}
                        </h3>
                        <p class="text-[15px] leading-[24px] text-[#4B5563] mb-6">
                            {{ $resource['description'] }}
                        </p>
                        <div class="mt-auto pt-4 border-t border-gray-100">
                            <x-ui.button
                                href="https://form.jotform.com/260064842411045"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="w-full justify-center py-3 h-auto font-semibold bg-eg-button hover:bg-eg-primary text-white"
                            >
                                Get the Resource
                            </x-ui.button>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="mt-10 text-center text-sm text-[#4B5563]">
                We may contact you about your enquiry. See our <a href="{{ route('legal.privacy') }}" class="font-semibold text-eg-heading hover:text-eg-accent underline underline-offset-4">Privacy Policy</a>.
            </p>
        </div>
    </section>

    <x-home.cta />
</x-layouts.app>
