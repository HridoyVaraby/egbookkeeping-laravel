@props([
    'title' => 'Ready to Simplify Your Bookkeeping?',
    'description' => 'Whether you are a UK sole trader preparing for Making Tax Digital, a landlord managing rental properties, a US real estate investor or a legal professional, we are here to help. Let us take care of your bookkeeping while you focus on your business.',
    'primaryButtonText' => 'Book Your Free Consultation Today',
    'primaryButtonLink' => route('contact'),
    'tagline' => 'Accurate Records | Reliable Support | Financial Clarity',
    'newTab' => false,
])

<section class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="relative bg-white rounded-lg shadow-lg border border-gray-100 overflow-hidden">
            <!-- Yellow left border -->
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#FFD700]"></div>
            
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 p-8 md:p-12 pl-10 md:pl-16">
                <!-- Left content -->
                <div class="flex-1 text-left">
                    <h2 class="text-3xl md:text-4xl font-bold text-eg-heading mb-4 font-display">
                        {!! str_replace('Bookkeeping', '<span class="text-[#FF6B35]">Bookkeeping</span>', e($title)) !!}
                    </h2>
                    <p class="text-eg-body text-base md:text-lg max-w-3xl leading-relaxed">
                        {{ $description }}
                    </p>
                    @if($tagline)
                        <p class="mt-4 text-sm font-semibold tracking-wide text-eg-heading">
                            {{ $tagline }}
                        </p>
                    @endif
                </div>
                
                <!-- Right button -->
                <div class="flex-shrink-0">
                    <x-ui.button 
                        size="lg" 
                        href="{{ $primaryButtonLink }}"
                        :target="$newTab ? '_blank' : null"
                        :rel="$newTab ? 'noopener noreferrer' : null"
                        :data-track="str_contains((string) $primaryButtonLink, 'calendly.com') ? 'calendly-click' : null"
                        class="bg-[#1E88E5] hover:bg-[#1976D2] text-white px-8 py-4 h-auto text-base font-semibold whitespace-normal text-center"
                    >
                        {{ $primaryButtonText }}
                    </x-ui.button>
                </div>
            </div>
        </div>
    </div>
</section>
