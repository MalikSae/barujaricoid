@extends('layouts.app')

@section('seo')
    <x-seo-meta
        :title="$post->meta_title ?? $post->title . ' - Barujari'"
        :description="$post->meta_description ?? $post->excerpt"
        :ogImage="$post->og_image ?? $post->featured_image"
        ogType="article"
        :canonicalUrl="route('blog.show', $post->slug)"
    />
@endsection

@push('structured-data')
<script type="application/ld+json">
{!! json_encode([
    "\x40context" => 'https://schema.org',
    "\x40type" => 'Article',
    'headline' => $post->title,
    'image' => $post->featured_image ? asset('storage/' . $post->featured_image) : asset('images/hero.jpg'),
    'datePublished' => $post->published_at?->toIso8601String(),
    'dateModified' => $post->updated_at->toIso8601String(),
    'author' => [
        "\x40type" => 'Person',
        'name' => $post->author?->name ?? 'Barujari',
    ],
    'publisher' => [
        "\x40type" => 'Organization',
        'name' => 'Barujari',
        'logo' => [
            "\x40type" => 'ImageObject',
            'url' => asset('images/logo-barujari.png'),
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<style>
    .post-header {
        background-color: var(--bg-soft);
        padding: 60px 0 40px;
    }
    .breadcrumb {
        font-size: 14px;
        color: var(--gray);
        margin-bottom: 24px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .breadcrumb a {
        color: var(--primary);
        font-weight: 500;
        transition: color 0.2s ease;
    }
    .breadcrumb a:hover {
        color: var(--primary-dark);
    }
    .breadcrumb span {
        color: var(--gray-light);
    }
    .post-title {
        font-size: 40px;
        line-height: 1.2;
        margin-bottom: 24px;
    }
    .post-meta {
        display: flex;
        align-items: center;
        gap: 16px;
        color: var(--gray);
        font-size: 15px;
        flex-wrap: wrap;
    }
    .post-meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .post-badge {
        background-color: var(--primary-light);
        color: var(--primary-dark);
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
    }
    .post-meta-divider {
        color: var(--border);
    }
    .post-content-section {
        padding: 60px 0;
    }
    .post-featured-image {
        width: 100%;
        max-height: 500px;
        border-radius: 24px;
        overflow: hidden;
        margin-bottom: 48px;
        background-color: var(--bg-soft);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .post-featured-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .post-body {
        max-width: 800px;
        margin: 0 auto;
        font-size: 18px;
        line-height: 1.8;
        color: var(--dark);
    }
    .post-body p {
        margin-bottom: 24px;
    }
    .post-body h2, .post-body h3, .post-body h4 {
        margin-top: 40px;
        margin-bottom: 20px;
    }
    .post-body ul, .post-body ol {
        margin-bottom: 24px;
        padding-left: 24px;
    }
    .post-body li {
        margin-bottom: 8px;
    }
    .post-body img {
        border-radius: 12px;
        margin: 32px 0;
    }
    
    /* Related Posts */
    .related-posts-section {
        padding: 80px 0;
        background-color: var(--bg-soft);
    }
    .related-header {
        text-align: center;
        margin-bottom: 48px;
    }
    .related-header h2 {
        font-size: 32px;
    }
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 32px;
    }
    .blog-card {
        background-color: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    .blog-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 32px rgba(var(--primary-rgb), 0.08);
        border-color: var(--primary-light);
    }
    .blog-img {
        height: 200px;
        background-color: var(--bg-soft);
        position: relative;
    }
    .blog-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .blog-img-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gray-light);
    }
    .blog-badge {
        position: absolute;
        top: 16px;
        left: 16px;
        background-color: var(--primary-light);
        color: var(--primary-dark);
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 600;
    }
    .blog-content {
        padding: 24px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .blog-meta-small {
        font-size: 13px;
        color: var(--gray);
        margin-bottom: 12px;
    }
    .blog-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 12px;
        line-height: 1.4;
    }
    .blog-title a {
        transition: color 0.2s ease;
    }
    .blog-title a:hover {
        color: var(--primary);
    }
    .blog-excerpt {
        color: var(--gray);
        font-size: 15px;
        margin-bottom: 24px;
        flex-grow: 1;
    }
    .blog-readmore {
        display: inline-flex;
        align-items: center;
        font-weight: 600;
        color: var(--primary);
        font-size: 15px;
        gap: 8px;
    }
    .blog-readmore:hover {
        color: var(--primary-dark);
    }
</style>

<div class="post-header">
    <div class="container" style="max-width: 900px;">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}">Blog</a>
            <span>/</span>
            @if($post->category)
                <a href="{{ route('blog.category', $post->category->slug) }}">{{ $post->category->name }}</a>
                <span>/</span>
            @endif
            <span>{{ $post->title }}</span>
        </div>
        
        <h1 class="post-title">{{ $post->title }}</h1>
        
        <div class="post-meta">
            @if($post->category)
                <div class="post-badge">{{ $post->category->name }}</div>
                <span class="post-meta-divider">•</span>
            @endif
            <div class="post-meta-item">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                {{ $post->published_at?->format('d M Y') ?? 'Draft' }}
            </div>
            @if($post->author)
                <span class="post-meta-divider">•</span>
                <div class="post-meta-item">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    {{ $post->author->name }}
                </div>
            @endif
        </div>
    </div>
</div>

<div class="post-content-section">
    <div class="container" style="max-width: 900px;">
        <div class="post-featured-image">
            @if($post->featured_image)
                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
            @else
                <div style="padding: 60px; color: var(--gray-light);">
                    <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            @endif
        </div>
        
        <div class="post-body">
            {!! $post->content !!}
        </div>
    </div>
</div>

@if($relatedPosts->count() > 0)
<div class="related-posts-section">
    <div class="container">
        <div class="related-header">
            <h2>Artikel Terkait</h2>
        </div>
        <div class="blog-grid">
            @foreach($relatedPosts as $related)
            <div class="blog-card">
                <div class="blog-img">
                    @if($related->category)
                        <div class="blog-badge">{{ $related->category->name }}</div>
                    @endif
                    @if($related->featured_image)
                        <img src="{{ asset('storage/' . $related->featured_image) }}" alt="{{ $related->title }}">
                    @else
                        <div class="blog-img-placeholder">
                            <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                </div>
                <div class="blog-content">
                    <div class="blog-meta-small">
                        {{ $related->published_at?->format('d M Y') ?? 'Draft' }}
                    </div>
                    <h3 class="blog-title">
                        <a href="{{ route('blog.show', $related->slug) }}">{{ $related->title }}</a>
                    </h3>
                    <div class="blog-excerpt">
                        {{ $related->excerpt ?? Str::limit(strip_tags($related->content), 100) }}
                    </div>
                    <div>
                        <a href="{{ route('blog.show', $related->slug) }}" class="blog-readmore">
                            Baca Selengkapnya
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
