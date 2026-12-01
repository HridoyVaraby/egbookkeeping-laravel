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

    <x-home.cta />
</x-layouts.app>
