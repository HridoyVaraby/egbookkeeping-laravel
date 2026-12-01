@php
    $faqs = [
        [
            'question' => 'Who do you provide bookkeeping services for?',
            'answer' => 'We primarily support UK sole traders, landlords and property investors, US real estate investors, law firms and solo practitioners. We also serve small businesses and startups across various industries.',
        ],
        [
            'question' => 'Do you provide Making Tax Digital support in the UK?',
            'answer' => 'Yes. We provide digital bookkeeping, income and expense tracking, reconciliations and quarterly reporting preparation to support eligible sole traders and landlords.',
        ],
        [
            'question' => 'Can you manage bookkeeping for multiple rental properties?',
            'answer' => 'Yes. We can organise rental income, expenses and financial reporting for individual properties or property portfolios, subject to the agreed service scope.',
        ],
        [
            'question' => 'Do you provide specialised bookkeeping for US law firms?',
            'answer' => "Yes. Our services include legal bookkeeping, operating account management, client retainer tracking and IOLTA reconciliation support based on your firm's requirements.",
        ],
        [
            'question' => 'Can you clean up my previous bookkeeping records?',
            'answer' => 'Yes. We offer catch-up and cleanup bookkeeping to help bring outdated, incomplete or unreconciled records up to date.',
        ],
        [
            'question' => 'Which accounting software do you use?',
            'answer' => 'We primarily work with QuickBooks Online and Xero. We also support other accounting, legal and property management platforms depending on client requirements.',
        ],
        [
            'question' => 'Can you work with my existing accountant or CPA?',
            'answer' => 'Yes. We can coordinate with your existing accountant, CPA or authorised tax agent to provide organised bookkeeping records and financial reports.',
        ],
        [
            'question' => 'How much do your bookkeeping services cost?',
            'answer' => 'Our pricing depends on transaction volume, the number of accounts or properties, record complexity and reporting requirements. Contact us for a free consultation and personalised quotation.',
        ],
        [
            'question' => 'How do you protect my financial information?',
            'answer' => 'We use agreed secure access methods, appropriate permissions and confidentiality procedures when handling financial records.',
        ],
        [
            'question' => 'How do I get started?',
            'answer' => 'Book a free consultation or complete our bookkeeping service request form. We will review your requirements and propose a suitable bookkeeping package.',
        ],
    ];
@endphp

<section 
    x-data="{ openIndex: 0 }"
    class="py-16 md:py-24 bg-white"
>
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-eg-heading mb-4 font-display">
                Frequently Asked <span class="text-[#FF6B35] italic">Questions</span>
            </h2>
            <p class="text-eg-body max-w-3xl mx-auto text-sm md:text-base">
                Got questions about our bookkeeping services? Here are some common inquiries to help you understand how we work and what we offer.
            </p>
        </div>

        <!-- FAQ Items -->
        <div class="max-w-4xl mx-auto space-y-4">
            @foreach($faqs as $index => $faq)
                <div
                    class="border-2 border-[#FFA500] rounded-lg overflow-hidden transition-all shadow-sm"
                >
                    <!-- Question -->
                    <button
                        @click="openIndex = (openIndex === {{ $index }} ? -1 : {{ $index }})"
                        class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors"
                        :class="{ 'bg-gray-50': openIndex === {{ $index }} }"
                    >
                        <span 
                            class="font-semibold text-base md:text-lg pr-4 font-display transition-colors"
                            :class="openIndex === {{ $index }} ? 'text-eg-heading' : 'text-gray-900'"
                        >
                            {{ $faq['question'] }}
                        </span>
                        <span class="flex-shrink-0 text-[#FF6B35]">
                            <i x-show="openIndex !== {{ $index }}" data-lucide="plus" class="h-6 w-6"></i>
                            <i x-show="openIndex === {{ $index }}" data-lucide="minus" class="h-6 w-6"></i>
                        </span>
                    </button>

                    <!-- Answer -->
                    <div 
                        x-show="openIndex === {{ $index }}"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="px-5 pb-5 pt-2 bg-gray-50"
                    >
                        <p class="text-eg-body text-sm md:text-base leading-relaxed">
                            {{ $faq['answer'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
