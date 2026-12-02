@props(['post'])

@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->meta_title ?: $post->title,
        'description' => Illuminate\Support\Str::limit(strip_tags($post->meta_description ?: $post->excerpt ?: $post->body), 160),
        'url' => route('blog.show', $post->slug),
        'image' => $post->getFeaturedImageUrl() ?: asset('ograph.png'),
        'datePublished' => $post->created_at->toIso8601String(),
        'dateModified' => $post->updated_at->toIso8601String(),
        'author' => [
            '@type' => 'Person',
            'name' => $post->author?->name ?? 'EG Bookkeeping LLC',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'EG Bookkeeping LLC',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('logo.svg'),
            ],
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => route('blog.show', $post->slug),
        ],
        'articleSection' => $post->category?->name ?? 'Bookkeeping',
        'wordCount' => str_word_count(strip_tags($post->body)),
        'inLanguage' => 'en-US',
    ];
@endphp

<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_PRETTY_PRINT) !!}
</script>
