@php
    $calendlyUrl = 'https://calendly.com/md-reazul-haque/30min';

    $platformAssets = [
        'QuickBooks Online' => asset('images/company-icons/QuickBooksOnlineLogo-removebg-preview-1.png'),
        'Xero' => asset('images/company-icons/xero-seeklogo.svg'),
        'Wave' => null,
        'Buildium' => asset('images/company-icons/Asset-1.png'),
        'Clio' => asset('images/company-icons/Logo_Clio-Logo-Blue-1024x338.png'),
        'CosmoLex' => asset('images/company-icons/CosmoLex1.png'),
        'LawPay' => asset('images/company-icons/Lawpay.png'),
        'LEAP' => asset('images/company-icons/LEAP-Logo.webp'),
    ];

    $relatedArticles = collect();
    $blogKeywords = $landing['blogKeywords'] ?? [];
    if (!empty($blogKeywords)) {
        try {
            $relatedArticles = \App\Models\Post::query()
                ->with('category')
                ->where('is_published', true)
                ->where(function ($query) use ($blogKeywords) {
                    foreach ($blogKeywords as $kw) {
                        $query->orWhere('title', 'like', '%' . $kw . '%');
                    }
                })
                ->latest()
                ->take(3)
                ->get();
        } catch (\Throwable) {
            $relatedArticles = collect();
        }
    }
@endphp

<x-layouts.app
    :title="$landing['seoTitle']"
    :description="$landing['metaDescription']"
    :keywords="$landing['keywords']"
>
    {{-- 1. SEO H1 Hero --}}
    <x-ui.page-hero
        :title="$landing['h1']"
        :description="$landing['heroSubtitle']"
        :breadcrumbs="$landing['breadcrumbs']"
    >
        <x-ui.button
            href="{{ $calendlyUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            data-track="calendly-click"
            class="bg-eg-button hover:bg-eg-primary text-white font-semibold px-6 py-3 h-auto shadow-sm"
        >
            <i data-lucide="calendar" class="w-4 h-4"></i>
            Book a Free Consultation
        </x-ui.button>
        <x-ui.button
            href="{{ route('pricing') }}"
            variant="outline"
            class="border-slate-200 bg-white text-eg-heading hover:border-eg-primary hover:text-eg-heading font-semibold px-6 py-3 h-auto"
        >
            View Bookkeeping Pricing
        </x-ui.button>
    </x-ui.page-hero>

    {{-- 2. Introduction & Bookkeeping Challenges --}}
    <section class="py-16 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-7 space-y-4">
                    <span class="inline-flex items-center rounded-full border border-[#FFD9C9] bg-[#FFF9F6] px-4 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-eg-accent">
                        {{ $landing['badge'] }}
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-[#1F2937] font-display leading-tight">
                        {{ $landing['introHeading'] }}
                    </h2>
                    <div class="space-y-4 pt-2 text-[16px] leading-[26px] text-[#4B5563]">
                        @foreach($landing['introParagraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5 rounded-[24px] border border-[#F6E7C6] bg-gradient-to-b from-white to-[#fff9ef] p-8 shadow-[0_12px_28px_rgba(15,23,42,0.06)]">
                    <h3 class="text-xl font-bold text-[#1F2937] font-display mb-5">
                        Common Bookkeeping Challenges We Solve
                    </h3>
                    <ul class="space-y-4">
                        @foreach($landing['challenges'] as $challenge)
                            <li class="flex items-start gap-3 text-[15px] leading-[24px] text-[#4B5563]">
                                <span class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#FFF4E4] text-eg-accent">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                </span>
                                <span>{{ $challenge }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Detailed Services & Deliverables --}}
    <section class="py-16 md:py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-12 space-y-3">
                <h2 class="text-3xl md:text-4xl font-bold text-[#1F2937] font-display">
                    {{ $landing['servicesHeading'] }}
                </h2>
                <p class="text-[16px] leading-[26px] text-[#4B5563]">
                    {{ $landing['servicesIntro'] }}
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">
                @foreach($landing['deliverables'] as $index => $item)
                    <div class="flex flex-col h-full rounded-[24px] border {{ $index % 2 === 1 ? 'border-[#F6E7C6] bg-gradient-to-b from-white to-[#fff9ef]' : 'border-[#E7EEF7] bg-gradient-to-b from-white to-[#f8fbff]' }} p-8 shadow-[0_12px_28px_rgba(15,23,42,0.06)]">
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#71B55E]/15 text-[#4E963B]">
                            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                        </div>
                        <h3 class="text-[20px] leading-[26px] font-semibold text-[#1F2937] font-display mb-3">
                            {{ $item['title'] }}
                        </h3>
                        <p class="text-[15px] leading-[24px] text-[#4B5563]">
                            {{ $item['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Benefits of Outsourcing --}}
    <section class="py-16 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-[#1F2937] font-display">
                    {{ $landing['benefitsHeading'] }}
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8 items-stretch">
                @foreach($landing['benefits'] as $benefit)
                    <div class="flex flex-col h-full rounded-[24px] border border-slate-100 bg-white p-8 shadow-[0_12px_28px_rgba(15,23,42,0.06)]">
                        <div class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFF4E4] text-eg-accent">
                            <i data-lucide="{{ $benefit['icon'] }}" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-[20px] leading-[26px] font-semibold text-[#1F2937] font-display mb-3">
                            {{ $benefit['title'] }}
                        </h3>
                        <p class="text-[15px] leading-[24px] text-[#4B5563]">
                            {{ $benefit['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Relevant Software & Credentials --}}
    <section class="py-16 md:py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6 space-y-4">
                    <h2 class="text-3xl md:text-4xl font-bold text-[#1F2937] font-display">
                        {{ $landing['softwareHeading'] }}
                    </h2>
                    <p class="text-[16px] leading-[26px] text-[#4B5563]">
                        {{ $landing['softwareIntro'] }}
                    </p>
                    <ul class="space-y-3 pt-2 text-[15px] leading-[24px] text-[#1F2937] font-medium">
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="badge-check" class="w-5 h-5 text-eg-accent shrink-0"></i>
                            QuickBooks Online Advanced Certified ProAdvisor
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="badge-check" class="w-5 h-5 text-eg-accent shrink-0"></i>
                            Xero Certified Advisor &amp; Wave ProAdvisor
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="award" class="w-5 h-5 text-eg-heading shrink-0"></i>
                            20+ Years of Accounting &amp; Finance Experience (MBA in Finance, ICAB C.A.-c.c.)
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-6 rounded-[24px] border border-slate-100 bg-white p-8 shadow-[0_12px_28px_rgba(15,23,42,0.06)]">
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 items-center justify-items-center">
                        @foreach($landing['software'] as $platform)
                            <div class="flex h-20 w-full items-center justify-center rounded-2xl border border-gray-100 bg-[#F8FBFF] px-4">
                                @if(!empty($platformAssets[$platform]))
                                    <img
                                        src="{{ $platformAssets[$platform] }}"
                                        alt="{{ $platform }} logo"
                                        class="max-h-12 max-w-full object-contain"
                                        loading="lazy"
                                        width="140"
                                        height="48"
                                    />
                                @else
                                    <span class="font-display font-bold text-eg-heading text-base">{{ $platform }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. How the Service Works (Condensed Flow) --}}
    <section class="py-16 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-12 space-y-3">
                <h2 class="text-3xl md:text-4xl font-bold text-[#1F2937] font-display">
                    How Our Service <span class="text-eg-accent">Works</span>
                </h2>
                <p class="text-[16px] leading-[26px] text-[#4B5563]">
                    A straightforward onboarding and monthly delivery process built around clear communication.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-6 items-stretch">
                @foreach($landing['steps'] as $step)
                    <div class="flex flex-col h-full rounded-[20px] border border-[#E7EEF7] bg-gradient-to-b from-white to-[#f8fbff] p-6 shadow-sm">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-eg-primary text-white text-sm font-bold mb-4">
                            {{ $step['number'] }}
                        </span>
                        <h3 class="text-[18px] leading-[24px] font-semibold text-[#1F2937] font-display mb-2">
                            {{ $step['title'] }}
                        </h3>
                        <p class="text-[14px] leading-[22px] text-[#4B5563]">
                            {{ $step['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Starting Price or Personalised Quotation --}}
    <section class="py-16 md:py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="rounded-[24px] border border-[#E7EEF7] bg-white p-8 md:p-12 shadow-[0_12px_28px_rgba(15,23,42,0.06)]">
                <div class="text-center max-w-3xl mx-auto space-y-3 mb-10">
                    <span class="inline-flex items-center rounded-full border border-[#E7EEF7] bg-[#F8FBFF] px-4 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-eg-heading">
                        {{ $landing['pricing']['eyebrow'] }}
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-[#1F2937] font-display">
                        {{ $landing['pricing']['title'] }}
                    </h2>
                    <p class="text-[16px] leading-[26px] text-[#4B5563]">
                        {{ $landing['pricing']['description'] }}
                    </p>
                </div>

                @if(($landing['pricing']['type'] ?? '') === 'fixed_uk' && !empty($landing['pricing']['tiers']))
                    <div class="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto mb-8">
                        @foreach($landing['pricing']['tiers'] as $tier)
                            <div class="rounded-2xl border border-[#F6E7C6] bg-gradient-to-b from-white to-[#fff9ef] p-6 text-center">
                                <h3 class="text-lg font-semibold text-[#1F2937] font-display">{{ $tier['label'] }}</h3>
                                <p class="text-3xl font-bold text-eg-heading font-display my-2">{{ $tier['price'] }}</p>
                                <p class="text-sm text-[#4B5563]">{{ $tier['note'] }}</p>
                            </div>
                        @endforeach
                    </div>
                    @if(!empty($landing['pricing']['footnote']))
                        <p class="text-center text-xs text-[#6B7280] max-w-3xl mx-auto mb-8">
                            {{ $landing['pricing']['footnote'] }}
                        </p>
                    @endif
                @endif

                <div class="flex flex-wrap items-center justify-center gap-4">
                    <x-ui.button
                        href="{{ route('pricing') }}"
                        class="bg-eg-button hover:bg-eg-primary text-white font-semibold px-6 py-3 h-auto"
                    >
                        Explore Full Pricing Packages
                    </x-ui.button>
                    <x-ui.button
                        href="{{ route('contact') }}"
                        variant="outline"
                        class="border-slate-200 bg-white text-eg-heading hover:border-eg-primary font-semibold px-6 py-3 h-auto"
                    >
                        Request a Personalised Quotation
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. Segment-Specific FAQs --}}
    <section x-data="{ openIndex: 0 }" class="py-16 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 max-w-3xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold text-eg-heading mb-4 font-display">
                    Frequently Asked <span class="text-[#FF6B35] italic">Questions</span>
                </h2>
                <p class="text-[16px] leading-[26px] text-[#4B5563]">
                    Common questions about how we deliver this service.
                </p>
            </div>

            <div class="max-w-4xl mx-auto space-y-4">
                @foreach($landing['faqs'] as $index => $faq)
                    <div class="border-2 border-[#FFA500] rounded-lg overflow-hidden transition-all shadow-sm">
                        <button
                            type="button"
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

    {{-- 9. Free Consultation CTA --}}
    <x-home.cta
        title="Ready to Simplify Your Bookkeeping?"
        description="Book a free 30-minute consultation to discuss your bookkeeping requirements, software setup and reporting goals."
        primaryButtonText="Book Your Free Consultation"
        primaryButtonLink="https://calendly.com/md-reazul-haque/30min"
        :newTab="true"
    />

    {{-- 10. Related Services & Articles --}}
    <section class="py-14 bg-white border-t border-gray-100">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-12 gap-10">
                <div class="{{ $relatedArticles->isNotEmpty() ? 'lg:col-span-5' : 'lg:col-span-12' }}">
                    <h2 class="text-2xl font-bold text-[#1F2937] font-display mb-5">
                        Related Bookkeeping Services &amp; Pages
                    </h2>
                    <div class="flex flex-wrap gap-3">
                        @foreach($landing['relatedLinks'] as $link)
                            <a
                                href="{{ url($link['url']) }}"
                                class="inline-flex items-center gap-2 rounded-xl border border-[#E7EEF7] bg-[#F8FBFF] px-4 py-2.5 text-sm font-semibold text-eg-heading transition-colors hover:border-eg-accent hover:text-eg-accent"
                            >
                                {{ $link['label'] }}
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        @endforeach
                    </div>
                </div>

                @if($relatedArticles->isNotEmpty())
                    <div class="lg:col-span-7">
                        <h2 class="text-2xl font-bold text-[#1F2937] font-display mb-5">
                            Related Articles
                        </h2>
                        <div class="grid sm:grid-cols-3 gap-4">
                            @foreach($relatedArticles as $article)
                                <a
                                    href="{{ route('blog.show', $article->slug) }}"
                                    class="group rounded-xl border border-gray-100 bg-gray-50 p-4 transition-all hover:border-eg-accent/50 hover:bg-white hover:shadow-sm"
                                >
                                    @if($article->category?->name)
                                        <span class="block text-xs font-semibold text-eg-accent mb-1">{{ $article->category->name }}</span>
                                    @endif
                                    <p class="text-sm font-semibold text-[#1F2937] group-hover:text-eg-heading line-clamp-3">
                                        {{ $article->title }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
