@php
    $calendlyUrl = 'https://calendly.com/md-reazul-haque/30min';
@endphp

<div class="mt-14 space-y-5">
    <div class="rounded-[24px] border border-[#E7EEF7] bg-gradient-to-b from-white to-[#f8fbff] p-6 sm:p-8 shadow-[0_12px_28px_rgba(15,23,42,0.06)]">
        <div class="flex flex-col sm:flex-row items-start gap-6">
            <img
                src="{{ asset('images/reaz.jpg') }}"
                alt="Md. Reazul Haque (Reaz) - Founder & CEO of EG Bookkeeping LLC"
                class="h-20 w-20 rounded-2xl object-cover border-2 border-white shadow-md shrink-0"
                loading="lazy"
                width="80"
                height="80"
            />
            <div class="flex-1 space-y-3">
                <div>
                    <span class="inline-block text-xs font-bold uppercase tracking-[0.2em] text-eg-accent mb-1">
                        About the Author
                    </span>
                    <h2 class="text-xl font-bold text-[#1F2937] font-display">
                        Md. Reazul Haque (Reaz)
                    </h2>
                </div>
                <p class="text-[15px] leading-[25px] text-[#4B5563]">
                    Md. Reazul Haque (Reaz) is the Founder &amp; CEO of EG Bookkeeping LLC, with over 20 years of accounting and finance experience. He holds an MBA in Finance, ICAB C.A.-c.c., QuickBooks Online Advanced Certified ProAdvisor and Xero Certified Advisor credentials. He specialises in remote bookkeeping, outsourced accounting, financial reporting and cloud accounting solutions for UK and US businesses.
                </p>
                <div class="pt-1 flex flex-wrap items-center gap-4">
                    <a
                        href="{{ route('about') }}"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-eg-heading hover:text-eg-accent transition-colors"
                    >
                        More about EG Bookkeeping
                        <span aria-hidden="true">→</span>
                    </a>
                    <a
                        href="{{ $calendlyUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-track="calendly-click"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-eg-accent hover:underline"
                    >
                        Book a Free Consultation
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200/80 bg-[#F8FAFC] px-5 py-4">
        <p class="text-xs leading-relaxed text-[#4B5563]">
            Articles about tax, Making Tax Digital or trust accounting are informational only — verify details against official sources such as GOV.UK or your tax professional before acting.
        </p>
    </div>
</div>
