<x-layouts.app 
    title="About EG Bookkeeping LLC | Certified Bookkeeping"
    description="Meet EG Bookkeeping LLC, led by a finance professional with 20+ years of experience and QuickBooks Online and Xero certifications."
>
    {{-- Page Hero --}}
    @php
        $breadcrumbs = [
            ['label' => 'Home', 'path' => route('home')],
            ['label' => 'About', 'path' => route('about')],
        ];

        $founderCredentials = [
            'MBA in Finance',
            'ICAB Chartered Accountancy Course Completed (C.A.-c.c.)',
            'QuickBooks Online Advanced Certified ProAdvisor',
            'Xero Certified Advisor',
            'Wave ProAdvisor',
            'Certificate of Completion: Accounting Cycle for Rentals',
        ];

        $certificates = [
            [
                'image' => asset('images/certificates/1.png'),
                'alt' => 'Certificate of Completion - Accounting Cycle for Rentals',
            ],
            [
                'image' => asset('images/certificates/2.png'),
                'alt' => 'QuickBooks Online Advanced Certification',
            ],
            [
                'image' => asset('images/certificates/3.png'),
                'alt' => 'Xero Advisor Certified',
            ],
        ];
    @endphp

    <x-ui.page-hero 
        title='Your Trusted Bookkeeping Partner in the <span class="text-eg-accent italic">UK &amp; USA</span>'
        description="Our objective is simple: clean books, clear numbers and better business decisions."
        :breadcrumbs="$breadcrumbs"
    />

    {{-- About Hero (5.1) --}}
    <section class="bg-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center max-w-7xl mx-auto">
                <!-- Left Side - Text Content -->
                <div class="space-y-4">
                    <h2 class="text-3xl md:text-4xl font-bold text-eg-heading mb-6 leading-tight font-display">
                        Your Trusted Bookkeeping Partner in the UK &amp; USA
                    </h2>
                    <p class="text-eg-body text-base leading-relaxed">
                        EG Bookkeeping LLC provides reliable remote bookkeeping and outsourced accounting services to UK sole traders, landlords, property investors, US real estate investors, law firms, solo practitioners and small businesses.
                    </p>
                    <p class="text-eg-body text-base leading-relaxed">
                        Led by a finance professional with over 20 years of accounting and finance experience, we combine practical financial expertise, professional integrity and modern cloud accounting technology to deliver accurate and dependable bookkeeping solutions.
                    </p>
                    <p class="text-eg-body text-base font-semibold leading-relaxed">
                        Our objective is simple: clean books, clear numbers and better business decisions.
                    </p>
                </div>

                <!-- Right Side - Image -->
                <div class="relative">
                    <div class="absolute -inset-4 bg-eg-accent/10 rounded-xl -z-10 transform rotate-3"></div>
                    <img
                        src="{{ asset('images/about-hero.jpg') }}"
                        alt="EG Bookkeeping LLC team providing professional bookkeeping services"
                        class="w-full h-auto rounded-lg shadow-lg"
                        loading="lazy"
                        width="640"
                        height="427"
                    />
                </div>
            </div>
        </div>
    </section>

    {{-- Who We Are (5.2), Vision (5.3) & Mission (5.4) --}}
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-4xl mx-auto mb-16 space-y-4">
                <h2 class="text-3xl md:text-4xl font-bold text-eg-heading mb-6 font-display">
                    Who We Are
                </h2>
                <p class="text-eg-body text-base leading-relaxed">
                    EG Bookkeeping LLC is a client-focused bookkeeping and outsourced accounting service provider supporting businesses in the United Kingdom and United States.
                </p>
                <p class="text-eg-body text-base leading-relaxed">
                    Our services are designed to help business owners maintain accurate financial records, simplify bookkeeping processes, improve cash flow visibility and prepare reliable financial reports.
                </p>
                <p class="text-eg-body text-base leading-relaxed">
                    We combine accounting experience with cloud accounting technology, industry-specific knowledge and personalised professional support.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-6xl mx-auto">
                {{-- Our Vision --}}
                <div class="group p-8 rounded-[24px] border border-[#F6E7C6] bg-gradient-to-b from-white to-[#fff9ef] shadow-[0_12px_28px_rgba(15,23,42,0.06)] hover:-translate-y-1 hover:shadow-[0_18px_36px_rgba(15,23,42,0.1)] transition-all duration-300">
                    <h3 class="text-2xl font-bold text-eg-accent mb-4 font-display">
                        Our Vision
                    </h3>
                    <p class="text-eg-body text-sm leading-relaxed">
                        To become a trusted international bookkeeping and outsourced accounting partner for small businesses, property investors and professional service firms, recognised for reliability, financial accuracy, professional integrity and long-term client relationships.
                    </p>
                </div>

                {{-- Our Mission --}}
                <div class="group p-8 rounded-[24px] border border-[#E7EEF7] bg-gradient-to-b from-white to-[#f8fbff] shadow-[0_12px_28px_rgba(15,23,42,0.06)] hover:-translate-y-1 hover:shadow-[0_18px_36px_rgba(15,23,42,0.1)] transition-all duration-300">
                    <h3 class="text-2xl font-bold text-eg-heading mb-4 font-display">
                        Our Mission
                    </h3>
                    <p class="text-eg-body text-sm leading-relaxed">
                        To provide accurate, timely, affordable and technology-enabled bookkeeping solutions that simplify financial management, support informed business decisions and allow our clients to focus on their core business activities.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Certifications (5.6) --}}
    <section class="bg-white py-16">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-4xl mx-auto mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-eg-heading mb-4 font-display">
                    Showcasing Our <span class="text-eg-accent italic">Expertise</span>
                </h2>
                <p class="text-eg-body text-base leading-relaxed">
                    Our professional qualifications and accounting software certifications reflect our commitment to continuous learning, reliable bookkeeping and high-quality client service.
                </p>
            </div>

            {{-- Certificates Grid --}}
            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                @foreach($certificates as $cert)
                    <div class="border-2 border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 bg-white group p-4">
                        <div class="aspect-[4/3] overflow-hidden rounded-lg bg-gray-50 flex items-center justify-center p-2">
                            <img
                                src="{{ $cert['image'] }}"
                                alt="{{ $cert['alt'] }}"
                                class="max-w-full max-h-full object-contain group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                                width="400"
                                height="300"
                            />
                        </div>
                        <p class="text-xs text-center mt-4 text-eg-body/60 font-medium">
                            {{ $cert['alt'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Platforms (Reused from home, 5.7) --}}
    <x-home.platforms />

    {{-- Why Choose EG --}}
    <x-about.why-eg />

    {{-- Founder (5.5) --}}
    <section class="bg-gray-50 py-16 relative overflow-hidden">
        {{-- Decorative Elements --}}
        <div class="absolute inset-0 opacity-5 pointer-events-none">
            <div class="absolute top-0 right-0 w-96 h-96 bg-eg-primary rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-eg-accent rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto container px-4">
            <div class="grid lg:grid-cols-[400px,1fr] gap-12 items-start">
                {{-- Left Side - Founder Image Card --}}
                <div class="order-2 lg:order-1">
                    <div class="relative">
                        {{-- Image Container --}}
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white group">
                            <img
                                src="{{ asset('images/reaz.jpg') }}"
                                alt="Md. Reazul Haque (Reaz) - Founder & CEO of EG Bookkeeping LLC"
                                class="w-full h-auto object-cover grayscale group-hover:grayscale-0 transition-all duration-700"
                                loading="lazy"
                                width="400"
                                height="500"
                            />
                            {{-- Overlay Gradient --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>

                            {{-- Name Badge on Image --}}
                            <div class="absolute bottom-0 left-0 right-0 p-6 text-white translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                <h4 class="text-2xl font-bold mb-1 font-display">
                                    Md. Reazul Haque (Reaz)
                                </h4>
                                <p class="text-eg-accent font-semibold text-base">
                                    Founder &amp; CEO | EG Bookkeeping LLC
                                </p>
                            </div>
                        </div>

                        {{-- Experience Badge --}}
                        <div class="absolute -top-6 -right-6 bg-eg-accent text-white rounded-full w-28 h-28 flex flex-col items-center justify-center shadow-xl border-4 border-white transform hover:scale-110 transition-transform duration-300">
                            <span class="text-4xl font-bold font-display">20+</span>
                            <span class="text-xs font-semibold uppercase tracking-wider">Years</span>
                        </div>
                    </div>
                </div>

                {{-- Right Side - Content --}}
                <div class="order-1 lg:order-2">
                    <div class="mb-6">
                        <span class="inline-block text-xs font-bold uppercase tracking-[0.2em] text-eg-accent mb-2">
                            20+ Years of Experience
                        </span>
                        <h3 class="text-3xl font-bold text-[#1F2937] font-display mb-1">
                            Md. Reazul Haque (Reaz)
                        </h3>
                        <p class="text-base font-semibold text-eg-accent mb-2">
                            Founder &amp; CEO | EG Bookkeeping LLC
                        </p>
                        <p class="text-sm font-medium text-[#4B5563]">
                            Accounting &amp; Finance Professional | Cloud Accounting Specialist | Remote Bookkeeping Consultant
                        </p>
                    </div>

                    {{-- Credentials --}}
                    <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6 shadow-sm">
                        <h4 class="text-sm font-bold uppercase tracking-wider text-[#1F2937] mb-3 font-display">
                            Professional Qualifications &amp; Credentials
                        </h4>
                        <ul class="grid sm:grid-cols-2 gap-x-6 gap-y-2 text-sm text-[#4B5563]">
                            @foreach($founderCredentials as $credential)
                                <li class="flex items-start gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-eg-accent shrink-0 mt-0.5"></i>
                                    <span>{{ $credential }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Bio Text (5 paragraphs) --}}
                    <div class="space-y-4 text-[#4B5563] text-base leading-relaxed mb-8">
                        <p>
                            With over 20 years of accounting and finance experience, including senior finance leadership roles across manufacturing and service industries, I bring extensive practical expertise in financial management, bookkeeping, financial reporting and business process improvement.
                        </p>
                        <p>
                            My professional experience includes financial reporting, budgeting, cash flow management, internal controls, ERP implementation and outsourced accounting.
                        </p>
                        <p>
                            As a QuickBooks Online Advanced Certified ProAdvisor, Xero Certified Advisor and Wave ProAdvisor, I founded EG Bookkeeping LLC to provide dependable, affordable and technology-enabled bookkeeping services to UK and US businesses.
                        </p>
                        <p>
                            My focus is on helping sole traders, landlords, real estate investors and legal professionals maintain accurate financial records and achieve greater financial clarity.
                        </p>
                        <p class="font-medium text-[#1F2937]">
                            I believe that technology should simplify bookkeeping without compromising professional accountability, confidentiality or the importance of human review.
                        </p>
                    </div>

                    {{-- Highlights Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm hover:border-eg-accent transition-colors">
                            <i data-lucide="award" class="w-6 h-6 text-eg-accent mb-2"></i>
                            <h5 class="text-sm font-bold text-[#1F2937] font-display">QuickBooks Online</h5>
                            <p class="text-xs text-eg-body">Advanced Certified ProAdvisor</p>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm hover:border-eg-accent transition-colors">
                            <i data-lucide="check-circle" class="w-6 h-6 text-eg-accent mb-2"></i>
                            <h5 class="text-sm font-bold text-[#1F2937] font-display">Xero Advisor</h5>
                            <p class="text-xs text-eg-body">Certified Advisor</p>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm hover:border-eg-accent transition-colors">
                            <i data-lucide="calendar" class="w-6 h-6 text-eg-accent mb-2"></i>
                            <h5 class="text-sm font-bold text-[#1F2937] font-display">20+ Years</h5>
                            <p class="text-xs text-eg-body">Accounting &amp; Finance</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <x-home.cta />
</x-layouts.app>
