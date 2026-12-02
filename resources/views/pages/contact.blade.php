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
        description="Remote bookkeeping and outsourced accounting for UK and US businesses. Book a free consultation or send your request to get started."
        :breadcrumbs="$breadcrumbs"
    >
        <x-ui.button
            href="#contact-form"
            variant="default"
            class="bg-eg-button hover:bg-eg-primary text-white font-semibold px-6 py-3 h-auto shadow-sm"
        >
            <i data-lucide="mail" class="w-4 h-4"></i>
            Contact Us
        </x-ui.button>
        <x-ui.button
            href="https://form.jotform.com/260064842411045"
            target="_blank"
            rel="noopener noreferrer"
            variant="default"
            class="bg-[#1E88E5] hover:bg-[#1976D2] text-white font-semibold px-6 py-3 h-auto shadow-sm"
        >
            <i data-lucide="file-text" class="w-4 h-4"></i>
            Service Request Form
        </x-ui.button>
        <x-ui.button
            href="https://wa.me/8801713301465"
            target="_blank"
            rel="noopener noreferrer"
            variant="default"
            class="bg-[#25D366] hover:bg-[#20BA5A] text-white font-semibold px-6 py-3 h-auto shadow-sm"
        >
            <i data-lucide="message-circle" class="w-4 h-4"></i>
            WhatsApp
        </x-ui.button>
    </x-ui.page-hero>

    {{-- Contact Section --}}
    <section id="contact-form" class="py-16 md:py-20 bg-white scroll-mt-20">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                
                {{-- Left Side - Form --}}
                <div class="lg:col-span-7 rounded-[24px] border border-[#E7EEF7] bg-white p-8 lg:p-10 shadow-[0_12px_28px_rgba(15,23,42,0.06)]">
                    <div class="mb-8">
                        <h2 class="text-3xl md:text-4xl font-bold mb-2 font-display">
                            <span class="text-eg-heading">Send Us a </span>
                            <span class="text-eg-accent italic">Message</span>
                        </h2>
                        <p class="text-[#4B5563] text-[16px] leading-[26px] font-normal">
                            Complete the form below and our team will respond within 24 business hours.
                        </p>
                    </div>

                    @if(session('success'))
                        <div class="mb-8 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800 flex items-start gap-3">
                            <i data-lucide="check-circle-2" class="w-5 h-5 text-green-600 shrink-0 mt-0.5"></i>
                            <span class="text-[15px] leading-[24px]">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" data-track="contact-form" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label for="name" class="text-[#1F2937] font-semibold text-[15px] leading-[24px] mb-2 block font-sans">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="name"
                                name="name" 
                                value="{{ old('name') }}"
                                placeholder="Your full name" 
                                required 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200/80 bg-white text-[#1F2937] placeholder:text-slate-400 focus:border-slate-400/80 focus:ring-1 focus:ring-slate-300/40 outline-none transition-colors @error('name') border-red-400 @enderror"
                            >
                            @error('name') <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="text-[#1F2937] font-semibold text-[15px] leading-[24px] mb-2 block font-sans">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="your@email.com" 
                                    required 
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200/80 bg-white text-[#1F2937] placeholder:text-slate-400 focus:border-slate-400/80 focus:ring-1 focus:ring-slate-300/40 outline-none transition-colors @error('email') border-red-400 @enderror"
                                >
                                @error('email') <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="phone" class="text-[#1F2937] font-semibold text-[15px] leading-[24px] mb-2 block font-sans">
                                    Phone / WhatsApp Number
                                </label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="+1 (555) 000-0000" 
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200/80 bg-white text-[#1F2937] placeholder:text-slate-400 focus:border-slate-400/80 focus:ring-1 focus:ring-slate-300/40 outline-none transition-colors @error('phone') border-red-400 @enderror"
                                >
                                @error('phone') <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="project_type" class="text-[#1F2937] font-semibold text-[15px] leading-[24px] mb-2 block font-sans">
                                Service Requested <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select 
                                    id="project_type" 
                                    name="project_type"
                                    required
                                    class="w-full px-4 py-3 pr-10 rounded-xl border border-slate-200/80 bg-white text-[#1F2937] focus:border-slate-400/80 focus:ring-1 focus:ring-slate-300/40 outline-none transition-colors appearance-none @error('project_type') border-red-400 @enderror"
                                >
                                    <option value="" disabled {{ old('project_type') ? '' : 'selected' }}>Select a bookkeeping service</option>
                                    @foreach($serviceOptions as $option)
                                        <option value="{{ $option }}" {{ old('project_type') == $option ? 'selected' : '' }}>{{ $option }}</option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 pointer-events-none absolute right-4 top-1/2 -translate-y-1/2"></i>
                            </div>
                            @error('project_type') <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="message" class="text-[#1F2937] font-semibold text-[15px] leading-[24px] mb-2 block font-sans">
                                Your Message <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                required
                                rows="5"
                                placeholder="Tell us about your business and how we can assist you..."
                                class="w-full px-4 py-3 rounded-xl border border-slate-200/80 bg-white text-[#1F2937] placeholder:text-slate-400 focus:border-slate-400/80 focus:ring-1 focus:ring-slate-300/40 outline-none transition-colors resize-none @error('message') border-red-400 @enderror"
                            >{{ old('message') }}</textarea>
                            @error('message') <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-2">
                            <x-ui.button 
                                type="submit" 
                                class="w-full py-3.5 h-auto text-base font-semibold bg-eg-button hover:bg-eg-primary text-white shadow-sm"
                            >
                                Submit Request
                            </x-ui.button>
                            <p class="text-center text-[14px] leading-[22px] text-[#4B5563] mt-4 italic font-sans">
                                We usually respond within 24 business hours.
                            </p>
                        </div>
                    </form>
                </div>

                {{-- Right Side - Contact Info --}}
                <div class="lg:col-span-5 space-y-6">
                    <div class="rounded-[24px] border border-[#E7EEF7] bg-gradient-to-b from-white to-[#f8fbff] p-8 shadow-[0_12px_28px_rgba(15,23,42,0.06)]">
                        <span class="inline-block text-xs font-bold uppercase tracking-[0.2em] text-eg-accent mb-2">
                            Direct Channels
                        </span>
                        <h2 class="text-2xl md:text-3xl font-bold text-[#1F2937] mb-3 font-display">
                            EG Bookkeeping LLC
                        </h2>
                        <p class="text-[#4B5563] text-[15px] leading-[24px] font-normal mb-8">
                            Prefer a more direct approach? Reach out to us via email, US telephone, WhatsApp, or schedule a free consultation directly.
                        </p>

                        <div class="space-y-5">
                            {{-- Email --}}
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 bg-[#FFF4E4] rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="mail" class="w-5 h-5 text-eg-accent"></i>
                                </div>
                                <div>
                                    <p class="text-[#1F2937] font-semibold text-[15px] leading-[24px] mb-0.5 font-sans">Email</p>
                                    <a href="mailto:reaz@egbookkeeping.com" class="text-[#4B5563] text-[15px] leading-[24px] font-normal hover:text-eg-accent block transition-colors break-all">
                                        reaz@egbookkeeping.com
                                    </a>
                                </div>
                            </div>

                            {{-- US Telephone --}}
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 bg-[#FFF4E4] rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="phone" class="w-5 h-5 text-eg-accent"></i>
                                </div>
                                <div>
                                    <p class="text-[#1F2937] font-semibold text-[15px] leading-[24px] mb-0.5 font-sans">US Telephone</p>
                                    <a href="tel:+15055232471" class="text-[#4B5563] text-[15px] leading-[24px] font-normal hover:text-eg-accent block transition-colors">
                                        +1 505 523 2471
                                    </a>
                                </div>
                            </div>

                            {{-- WhatsApp / International --}}
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 bg-green-50 rounded-xl flex items-center justify-center flex-shrink-0 border border-green-100">
                                    <i data-lucide="message-circle" class="w-5 h-5 text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-[#1F2937] font-semibold text-[15px] leading-[24px] mb-0.5 font-sans">WhatsApp / International</p>
                                    <div class="space-y-0.5">
                                        <a href="https://wa.me/8801713301465" target="_blank" rel="noopener noreferrer" class="text-[#4B5563] text-[15px] leading-[24px] font-normal hover:text-green-600 block transition-colors">
                                            +880 171 330 1465
                                        </a>
                                        <a href="https://wa.me/8801973301465" target="_blank" rel="noopener noreferrer" class="text-[#4B5563] text-[15px] leading-[24px] font-normal hover:text-green-600 block transition-colors">
                                            +880 197 330 1465
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-gray-100 pt-5 space-y-5">
                                {{-- Service Coverage & Delivery --}}
                                <div class="flex items-start gap-4">
                                    <div class="w-11 h-11 bg-[#EEF6FF] rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i data-lucide="globe" class="w-5 h-5 text-eg-heading"></i>
                                    </div>
                                    <div>
                                        <p class="text-[#1F2937] font-semibold text-[15px] leading-[24px] mb-0.5 font-sans">Service Coverage &amp; Delivery</p>
                                        <p class="text-[#4B5563] text-[15px] leading-[24px] font-normal">
                                            Coverage: United Kingdom &amp; United States
                                        </p>
                                        <p class="text-[#4B5563] text-[15px] leading-[24px] font-normal">
                                            Delivery: Remote / Online
                                        </p>
                                    </div>
                                </div>

                                {{-- Registered / Mailing Address --}}
                                <div class="flex items-start gap-4">
                                    <div class="w-11 h-11 bg-[#EEF6FF] rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i data-lucide="map-pin" class="w-5 h-5 text-eg-heading"></i>
                                    </div>
                                    <div>
                                        <p class="text-[#1F2937] font-semibold text-[15px] leading-[24px] mb-0.5 font-sans">Registered / Mailing Address</p>
                                        <p class="text-[#4B5563] text-[15px] leading-[24px] font-normal">
                                            1209 MOUNTAIN ROAD PL NE, STE R, ALBUQUERQUE, NM 87110, USA
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Online Actions Card --}}
                    <div class="rounded-[24px] border border-[#F6E7C6] bg-gradient-to-b from-white to-[#fff9ef] p-8 shadow-[0_12px_28px_rgba(15,23,42,0.06)] space-y-5">
                        <div>
                            <h3 class="text-xl font-bold text-[#1F2937] font-display mb-1">
                                Ready to Get Started Online?
                            </h3>
                            <p class="text-[14px] leading-[22px] text-[#4B5563]">
                                Choose a quick option below to schedule your call or share your bookkeeping requirements.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <a
                                href="https://calendly.com/md-reazul-haque/30min"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-track="calendly-click"
                                class="group flex items-center justify-between gap-4 rounded-xl border border-[#E7EEF7] bg-white p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-eg-heading/40 hover:shadow-sm"
                            >
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 bg-[#EEF6FF] rounded-lg flex items-center justify-center shrink-0">
                                        <i data-lucide="calendar" class="w-5 h-5 text-eg-heading"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Consultation</p>
                                        <p class="text-[15px] font-semibold text-[#1F2937] group-hover:text-eg-heading transition-colors">
                                            Book a Free Consultation (Calendly)
                                        </p>
                                    </div>
                                </div>
                                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-400 group-hover:text-eg-heading shrink-0"></i>
                            </a>

                            <a
                                href="https://form.jotform.com/260064842411045"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex items-center justify-between gap-4 rounded-xl border border-[#F6E7C6] bg-white p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-eg-accent/40 hover:shadow-sm"
                            >
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 bg-[#FFF4E4] rounded-lg flex items-center justify-center shrink-0">
                                        <i data-lucide="file-text" class="w-5 h-5 text-eg-accent"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Service Request</p>
                                        <p class="text-[15px] font-semibold text-[#1F2937] group-hover:text-eg-accent transition-colors">
                                            Bookkeeping Service Request Form
                                        </p>
                                    </div>
                                </div>
                                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-400 group-hover:text-eg-accent shrink-0"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Map placeholder if needed --}}
</x-layouts.app>
