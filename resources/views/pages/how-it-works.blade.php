<x-layouts.app 
    title="How Our Bookkeeping Services Work"
    description="Discover our simple remote bookkeeping process, from free consultation and secure onboarding to reconciliations and financial reporting."
>
    {{-- Page Hero --}}
    @php
        $breadcrumbs = [
            ['label' => 'Home', 'path' => route('home')],
            ['label' => 'How It Works', 'path' => route('how-it-works')],
        ];

        $steps = [
            [
                'number' => 'Step 01',
                'label' => 'Consultation',
                'title' => 'Free Initial Consultation',
                'description' => 'We discuss your business, bookkeeping requirements, accounting software, transaction volume and reporting needs.',
                'subtitle' => 'Zoom, Google Meet, Phone or WhatsApp',
                'icon' => 'phone',
                'side' => 'left',
            ],
            [
                'number' => 'Step 02',
                'label' => 'Assessment',
                'title' => 'Bookkeeping Review & Assessment',
                'description' => 'We review the available financial information and identify existing bookkeeping requirements, backlogs or areas requiring reconciliation.',
                'subtitle' => 'QuickBooks Online / Xero & Records Review',
                'icon' => 'file-text',
                'side' => 'right',
            ],
            [
                'number' => 'Step 03',
                'label' => 'Proposal',
                'title' => 'Proposal & Service Agreement',
                'description' => 'We provide a personalised proposal outlining the agreed scope of work, pricing, responsibilities and reporting schedule.',
                'subtitle' => 'Clear Scope, Pricing & E-Signature',
                'icon' => 'file-signature',
                'side' => 'left',
            ],
            [
                'number' => 'Step 04',
                'label' => 'Onboarding',
                'title' => 'Secure Onboarding',
                'description' => 'We establish appropriate software access, document-sharing procedures, accounting requirements and communication channels.',
                'subtitle' => 'Protected Access & Document Workflows',
                'icon' => 'lock',
                'side' => 'right',
            ],
            [
                'number' => 'Step 05',
                'label' => 'Execution',
                'title' => 'Bookkeeping & Reconciliation',
                'description' => 'We record and categorise transactions, reconcile accounts and review financial records according to the agreed scope.',
                'subtitle' => 'Accurate Transaction Processing',
                'icon' => 'briefcase',
                'side' => 'left',
            ],
            [
                'number' => 'Step 06',
                'label' => 'Reporting',
                'title' => 'Review & Financial Reporting',
                'description' => 'Financial records are reviewed, and agreed reports are prepared to help you understand your business performance.',
                'subtitle' => 'P&L, Balance Sheet & Custom Reports',
                'icon' => 'bar-chart-2',
                'side' => 'right',
            ],
            [
                'number' => 'Step 07',
                'label' => 'Support',
                'title' => 'Ongoing Support & Communication',
                'description' => 'We continue providing bookkeeping support, agreed monthly reporting and communication with your accountant or tax professional where required.',
                'subtitle' => 'Dedicated UK & US Ongoing Support',
                'icon' => 'check-circle',
                'side' => 'left',
            ],
        ];
    @endphp

    <x-ui.page-hero 
        title="How Our Bookkeeping Services Work"
        description="Getting started with EG Bookkeeping LLC is simple. Our structured onboarding and bookkeeping process helps ensure clear communication, organised records and consistent financial reporting."
        :breadcrumbs="$breadcrumbs"
    />

    {{-- How It Works Timeline (STEP 08) --}}
    <section class="bg-gradient-to-b from-white to-slate-50 py-16 md:py-24">
        <div class="container mx-auto px-4">
            <!-- Timeline -->
            <div class="relative mx-auto max-w-5xl">
                <!-- Center line -->
                <div class="absolute bottom-0 left-1/2 top-0 hidden w-px -translate-x-1/2 bg-gradient-to-b from-[#FFD59E] via-[#FFA500] to-[#D7E7F8] md:block">
                </div>

                <!-- Steps -->
                <div class="space-y-8 md:space-y-10">
                    @foreach($steps as $step)
                        <div class="relative flex flex-col items-stretch justify-between md:flex-row md:items-center">
                            <!-- Left Side Content -->
                            <div class="w-full md:w-5/12">
                                @if($step['side'] === 'left')
                                    <div
                                        class="relative flex min-h-[220px] flex-col justify-center overflow-hidden rounded-[28px] border border-white/80 bg-white p-6 shadow-[0_16px_40px_rgba(15,23,42,0.08)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_22px_60px_rgba(15,23,42,0.12)] md:p-8">
                                        <div class="absolute right-0 top-0 h-24 w-24 rounded-bl-full bg-[#FFF4E4]"></div>
                                        <div class="relative z-10 flex items-center gap-3">
                                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FFB326] to-[#FF8C1A] text-white shadow-lg">
                                                <i data-lucide="{{ $step['icon'] }}" class="h-5 w-5"></i>
                                            </span>
                                            <div>
                                                <p class="mb-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#1E88E5]">{{ $step['number'] }}</p>
                                                <p class="text-xs text-eg-subheading">{{ $step['subtitle'] }}</p>
                                            </div>
                                        </div>
                                        <h2 class="relative z-10 mt-5 text-2xl font-bold text-[#E91E63] font-display">{{ $step['title'] }}</h2>
                                        <p class="relative z-10 mt-3 max-w-sm text-sm leading-7 text-eg-body">{{ $step['description'] }}</p>
                                    </div>
                                @else
                                    <div class="hidden pr-10 text-right md:block">
                                        <p class="text-sm font-semibold text-[#1E88E5]">{{ $step['number'] }}</p>
                                        <p class="text-xs uppercase tracking-[0.18em] text-eg-subheading">{{ $step['label'] }}</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Center Circle Dot -->
                            <div
                                class="absolute left-1/2 z-10 hidden -translate-x-1/2 items-center justify-center md:flex">
                                <div class="h-4 w-4 rounded-full border-4 border-white bg-[#1E88E5] shadow-md"></div>
                            </div>

                            <!-- Right Side Content -->
                            <div class="w-full md:w-5/12 mt-4 md:mt-0">
                                @if($step['side'] === 'right')
                                    <div
                                        class="relative flex min-h-[220px] flex-col justify-center overflow-hidden rounded-[28px] border border-white/80 bg-white p-6 shadow-[0_16px_40px_rgba(15,23,42,0.08)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_22px_60px_rgba(15,23,42,0.12)] md:p-8">
                                        <div class="absolute left-0 top-0 h-24 w-24 rounded-br-full bg-[#EEF6FF]"></div>
                                        <div class="relative z-10 flex items-center gap-3">
                                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FFB326] to-[#FF8C1A] text-white shadow-lg">
                                                <i data-lucide="{{ $step['icon'] }}" class="h-5 w-5"></i>
                                            </span>
                                            <div>
                                                <p class="mb-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#1E88E5]">{{ $step['number'] }}</p>
                                                <p class="text-xs text-eg-subheading">{{ $step['subtitle'] }}</p>
                                            </div>
                                        </div>
                                        <h2 class="relative z-10 mt-5 text-2xl font-bold text-[#E91E63] font-display">{{ $step['title'] }}</h2>
                                        <p class="relative z-10 mt-3 max-w-sm text-sm leading-7 text-eg-body">{{ $step['description'] }}</p>
                                    </div>
                                @else
                                    <div class="hidden pl-10 text-left md:block">
                                        <p class="text-sm font-semibold text-[#1E88E5]">{{ $step['number'] }}</p>
                                        <p class="text-xs uppercase tracking-[0.18em] text-eg-subheading">{{ $step['label'] }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-16 md:py-24 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="mx-auto max-w-5xl">
                <div class="relative bg-white rounded-lg shadow-lg overflow-hidden">
                    <!-- Yellow left border -->
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#FFD700]"></div>
                    
                    <div class="flex flex-col md:flex-row items-center justify-between gap-8 p-8 md:p-12 pl-10 md:pl-16">
                        <!-- Left content -->
                        <div class="flex-1 text-left">
                            <h2 class="text-3xl md:text-4xl font-bold text-eg-heading mb-4 font-display">
                                Start Your <span class="text-[#FF6B35]">Bookkeeping</span> Journey With a Free Consultation.
                            </h2>
                            <p class="text-eg-body text-base md:text-lg max-w-2xl leading-relaxed">
                                Whether you are a UK sole trader preparing for Making Tax Digital, a landlord managing rental properties, a US real estate investor or a legal professional, we are here to help.
                            </p>
                            <p class="mt-4 text-sm font-semibold tracking-wide text-eg-heading">
                                Accurate Records | Reliable Support | Financial Clarity
                            </p>
                        </div>
                        
                        <!-- Right button -->
                        <div class="flex-shrink-0">
                            <x-ui.button 
                                size="lg" 
                                href="https://calendly.com/md-reazul-haque/30min"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="bg-[#1E88E5] hover:bg-[#1976D2] text-white px-8 py-6 text-base font-semibold whitespace-nowrap"
                            >
                                Book a Free Consultation
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
