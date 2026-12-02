<section class="py-12 md:py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="relative bg-white rounded-lg shadow-lg border border-gray-100 overflow-hidden">
            <!-- Yellow left border -->
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#FFD700]"></div>

            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 p-8 md:p-12 pl-10 md:pl-16">
                <!-- Left content -->
                <div class="flex-1 text-left space-y-3">
                    <h2 class="text-2xl md:text-3xl font-bold text-eg-heading font-display">
                        Making Tax Digital for Income Tax: <span class="text-[#FF6B35]">Are You Ready?</span>
                    </h2>
                    <p class="text-eg-body text-base leading-relaxed">
                        Making Tax Digital is changing how UK sole traders and landlords maintain and report their financial records.
                    </p>
                    <p class="text-eg-body text-base leading-relaxed">
                        Whether you are already within the MTD requirements or preparing for an upcoming deadline, EG Bookkeeping LLC can help you organise your financial records and simplify your digital bookkeeping.
                    </p>
                    <p class="text-eg-body text-base leading-relaxed">
                        Our services include digital record keeping, income and expense tracking, bank reconciliations, QuickBooks and Xero bookkeeping, and quarterly reporting preparation.
                    </p>
                    <p class="text-[#1F2937] text-base font-semibold pt-1">
                        <a href="{{ route('services.mtd-support') }}" class="text-eg-heading hover:text-[#FF6B35] underline underline-offset-4 transition-colors">
                            Get Your Books Ready for Making Tax Digital.
                        </a>
                    </p>
                </div>

                <!-- Right actions -->
                <div class="flex flex-col items-start lg:items-end gap-3 flex-shrink-0">
                    <x-ui.button
                        size="lg"
                        href="https://calendly.com/md-reazul-haque/30min"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-track="calendly-click"
                        class="bg-[#1E88E5] hover:bg-[#1976D2] text-white px-8 py-4 h-auto text-base font-semibold whitespace-normal text-center"
                    >
                        Book a Free MTD Consultation
                    </x-ui.button>
                    <a
                        href="{{ route('services.mtd-support') }}"
                        class="text-sm font-semibold text-eg-heading hover:text-[#FF6B35] underline underline-offset-4 transition-colors"
                    >
                        Explore Making Tax Digital Bookkeeping Support →
                    </a>
                    <a
                        href="https://www.gov.uk/guidance/find-out-if-and-when-you-need-to-use-making-tax-digital-for-income-tax"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-sm font-semibold text-eg-heading hover:text-[#FF6B35] underline underline-offset-4 transition-colors"
                    >
                        Check your MTD eligibility on GOV.UK
                    </a>
                </div>
            </div>

            <!-- Threshold fine print -->
            <div class="border-t border-gray-100 bg-gray-50/70 px-8 md:px-12 pl-10 md:pl-16 py-4">
                <p class="text-xs text-gray-500 leading-relaxed">
                    <strong class="text-gray-700">2026/27 tax year:</strong> Qualifying income above this threshold. Subject to HMRC eligibility rules and exemptions. Qualifying income generally refers to combined gross self-employment and property income before expenses. The above thresholds follow HMRC's published implementation schedule.
                </p>
            </div>
        </div>
    </div>
</section>
