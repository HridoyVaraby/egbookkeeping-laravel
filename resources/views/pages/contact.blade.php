<x-layouts.app 
    title="Contact EG Bookkeeping LLC | Free Consultation"
    description="Contact EG Bookkeeping LLC for reliable UK and US bookkeeping services. Book a free consultation or submit your bookkeeping service request."
>
    {{-- Page Hero --}}
    @php
        $breadcrumbs = [
            ['label' => 'Home', 'path' => route('home')],
            ['label' => 'Contact', 'path' => route('contact')],
        ];

        $serviceOptions = [
            'UK Sole Trader Bookkeeping',
            'UK Landlord Bookkeeping',
            'MTD Support',
            'US Real Estate Bookkeeping',
            'Law Firm Bookkeeping',
            'Monthly Bookkeeping',
            'Catch-Up & Clean-Up',
            'Outsourced Accounting',
            'Payroll & Tax Prep Support',
            'Other',
        ];
    @endphp

    <x-ui.page-hero 
        title='<span class="text-eg-accent italic">Contact</span> Us'
        description="Remote bookkeeping and outsourced accounting services across the United Kingdom and United States."
        :breadcrumbs="$breadcrumbs"
    />

    {{-- Intro & Quick Contact CTAs (7.1 & 7.4) --}}
    <section class="py-12 md:py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="max-w-3xl mx-auto text-center space-y-4">
                <h2 class="text-3xl md:text-4xl font-bold text-eg-heading font-display">
                    Let's Discuss Your Bookkeeping Requirements
                </h2>
                <p class="text-[16px] leading-[26px] text-[#4B5563]">
                    Are you looking for reliable bookkeeping support for your business, rental properties or legal practice?
                </p>
                <p class="text-[16px] leading-[26px] text-[#4B5563]">
                    EG Bookkeeping LLC provides remote bookkeeping and outsourced accounting services to clients across the United Kingdom and United States.
                </p>
                <p class="text-[16px] leading-[26px] text-[#4B5563]">
                    Whether you need monthly bookkeeping, MTD preparation, real estate accounting, legal bookkeeping or historical cleanup, we would be pleased to discuss your requirements.
                </p>
                <p class="text-[16px] leading-[26px] text-[#1F2937] font-semibold">
                    Book a free consultation or complete our bookkeeping service request form to get started.
                </p>

                <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                    <x-ui.button
                        href="#contact-form"
                        variant="default"
                        class="bg-eg-button hover:bg-eg-primary text-white font-semibold px-6 py-3"
                    >
                        <i data-lucide="mail" class="w-4 h-4"></i>
                        Contact Us
                    </x-ui.button>
                    <x-ui.button
                        href="https://form.jotform.com/260064842411045"
                        target="_blank"
                        rel="noopener noreferrer"
                        variant="default"
                        class="bg-[#1E88E5] hover:bg-[#1976D2] text-white font-semibold px-6 py-3"
                    >
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        Service Request Form
                    </x-ui.button>
                    <x-ui.button
                        href="https://wa.me/8801713301465"
                        target="_blank"
                        rel="noopener noreferrer"
                        variant="default"
                        class="bg-[#25D366] hover:bg-[#20BA5A] text-white font-semibold px-6 py-3"
                    >
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                        WhatsApp
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact Section --}}
    <section id="contact-form" class="py-16 bg-white scroll-mt-20">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16">
                
                {{-- Left Side - Form --}}
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-2 font-display">
                        <span class="text-eg-heading">Send Us a </span>
                        <span class="text-eg-accent italic">Message</span>
                    </h2>
                    <p class="text-[#4B5563] text-[16px] leading-[26px] mb-8 font-normal">
                        Complete the form below and our team will respond within 24 business hours.
                    </p>

                    @if(session('success'))
                        <div class="mb-8 p-4 bg-green-50 border-l-4 border-green-500 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label for="name" class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-2 block font-sans">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="name"
                                name="name" 
                                value="{{ old('name') }}"
                                placeholder="Your full name" 
                                required 
                                class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:border-eg-accent focus:ring-2 focus:ring-eg-accent/20 outline-none transition-all @error('name') border-red-500 @enderror"
                            >
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-2 block font-sans">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="your@email.com" 
                                    required 
                                    class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:border-eg-accent focus:ring-2 focus:ring-eg-accent/20 outline-none transition-all @error('email') border-red-500 @enderror"
                                >
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="phone" class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-2 block font-sans">
                                    Phone / WhatsApp Number
                                </label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="+1 (555) 000-0000" 
                                    class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:border-eg-accent focus:ring-2 focus:ring-eg-accent/20 outline-none transition-all @error('phone') border-red-500 @enderror"
                                >
                                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="project_type" class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-2 block font-sans">
                                Service Requested <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="project_type" 
                                name="project_type"
                                required
                                class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:border-eg-accent focus:ring-2 focus:ring-eg-accent/20 outline-none transition-all appearance-none bg-white @error('project_type') border-red-500 @enderror"
                            >
                                <option value="" disabled {{ old('project_type') ? '' : 'selected' }}>Select a bookkeeping service</option>
                                @foreach($serviceOptions as $option)
                                    <option value="{{ $option }}" {{ old('project_type') == $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                            @error('project_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="message" class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-2 block font-sans">
                                Your Message <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                required
                                rows="5"
                                placeholder="Tell us about your business and how we can assist you..."
                                class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:border-eg-accent focus:ring-2 focus:ring-eg-accent/20 outline-none transition-all resize-none @error('message') border-red-500 @enderror"
                            >{{ old('message') }}</textarea>
                            @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-2">
                            <x-ui.button 
                                type="submit" 
                                variant="primary"
                                class="w-full py-4 text-lg"
                            >
                                Submit Request
                            </x-ui.button>
                            <p class="text-center text-[14px] leading-[24px] text-[#4B5563] mt-4 italic font-sans">
                                We usually respond within 24 business hours.
                            </p>
                        </div>
                    </form>
                </div>

                {{-- Right Side - Contact Info --}}
                <div class="rounded-[24px] border border-[#E7EEF7] bg-gradient-to-b from-white to-[#f8fbff] p-8 lg:p-10 shadow-[0_12px_28px_rgba(15,23,42,0.06)]">
                    <h2 class="text-3xl md:text-4xl font-bold text-[#1F2937] mb-4 font-display">
                        EG Bookkeeping LLC
                    </h2>
                    <p class="text-[#4B5563] text-[16px] leading-[26px] font-normal mb-8">
                        Prefer a more direct approach? Reach out to us via email, US telephone, WhatsApp, or schedule a free consultation directly.
                    </p>

                    <div class="space-y-6">
                        {{-- Email --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-eg-accent/10 rounded flex items-center justify-center flex-shrink-0">
                                <i data-lucide="mail" class="w-5 h-5 text-eg-accent"></i>
                            </div>
                            <div>
                                <p class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-1 font-sans">Email</p>
                                <a href="mailto:reaz@egbookkeeping.com" class="text-[#4B5563] text-[16px] leading-[26px] font-normal hover:text-eg-accent block transition-colors">
                                    reaz@egbookkeeping.com
                                </a>
                            </div>
                        </div>

                        {{-- US Telephone --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-eg-accent/10 rounded flex items-center justify-center flex-shrink-0">
                                <i data-lucide="phone" class="w-5 h-5 text-eg-accent"></i>
                            </div>
                            <div>
                                <p class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-1 font-sans">US Telephone</p>
                                <a href="tel:+15055232471" class="text-[#4B5563] text-[16px] leading-[26px] font-normal hover:text-eg-accent block transition-colors">
                                    +1 505 523 2471
                                </a>
                            </div>
                        </div>

                        {{-- WhatsApp / International --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-green-50 rounded flex items-center justify-center flex-shrink-0 border border-green-100">
                                <i data-lucide="message-circle" class="w-5 h-5 text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-1 font-sans">WhatsApp / International</p>
                                <div class="space-y-1">
                                    <a href="https://wa.me/8801713301465" target="_blank" rel="noopener noreferrer" class="text-[#4B5563] text-[16px] leading-[26px] font-normal hover:text-green-600 block transition-colors">
                                        +880 171 330 1465
                                    </a>
                                    <a href="https://wa.me/8801973301465" target="_blank" rel="noopener noreferrer" class="text-[#4B5563] text-[16px] leading-[26px] font-normal hover:text-green-600 block transition-colors">
                                        +880 197 330 1465
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Service Request Form (Jotform) --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-eg-accent/10 rounded flex items-center justify-center flex-shrink-0">
                                <i data-lucide="file-text" class="w-5 h-5 text-eg-accent"></i>
                            </div>
                            <div>
                                <p class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-1 font-sans">Service Request</p>
                                <a href="https://form.jotform.com/260064842411045" target="_blank" rel="noopener noreferrer" class="text-eg-link text-[16px] leading-[26px] font-medium hover:underline block transition-colors">
                                    Bookkeeping Service Request Form
                                </a>
                            </div>
                        </div>

                        {{-- Free Consultation (Calendly) --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-eg-accent/10 rounded flex items-center justify-center flex-shrink-0">
                                <i data-lucide="calendar" class="w-5 h-5 text-eg-accent"></i>
                            </div>
                            <div>
                                <p class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-1 font-sans">Consultation</p>
                                <a href="https://calendly.com/md-reazul-haque/30min" target="_blank" rel="noopener noreferrer" class="text-eg-link text-[16px] leading-[26px] font-medium hover:underline block transition-colors">
                                    Book a Free Consultation (Calendly)
                                </a>
                            </div>
                        </div>

                        {{-- Service Coverage & Delivery --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-eg-accent/10 rounded flex items-center justify-center flex-shrink-0">
                                <i data-lucide="globe" class="w-5 h-5 text-eg-accent"></i>
                            </div>
                            <div>
                                <p class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-1 font-sans">Service Coverage &amp; Delivery</p>
                                <p class="text-[#4B5563] text-[16px] leading-[26px] font-normal">
                                    Coverage: United Kingdom &amp; United States
                                </p>
                                <p class="text-[#4B5563] text-[16px] leading-[26px] font-normal">
                                    Delivery: Remote / Online
                                </p>
                            </div>
                        </div>

                        {{-- Registered / Mailing Address --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-eg-accent/10 rounded flex items-center justify-center flex-shrink-0">
                                <i data-lucide="map-pin" class="w-5 h-5 text-eg-accent"></i>
                            </div>
                            <div>
                                <p class="text-[#1F2937] font-semibold text-[16px] leading-[26px] mb-1 font-sans">Registered / Mailing Address</p>
                                <p class="text-[#4B5563] text-[16px] leading-[26px] font-normal">
                                    1209 MOUNTAIN ROAD PL NE, STE R, ALBUQUERQUE, NM 87110, USA
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Map placeholder if needed --}}
</x-layouts.app>
