@extends('layouts.app')

@section('seo')
    <x-seo-meta
        :title="isset($category) ? 'Kategori: ' . $category->name . ' - Blog Barujari' : 'Blog & Artikel - Barujari'"
        :description="isset($category) ? ($category->description ?? 'Artikel dengan kategori ' . $category->name . ' dari Barujari.') : 'Informasi dan tips seputar kesehatan serta air mineral alami dari Barujari.'"
        :canonicalUrl="isset($category) ? route('blog.category', $category->slug) : url('/blog')"
    />
@endsection

@section('content')
<style>
    .blog-header {
        background-color: var(--bg-soft);
        padding: 80px 0 60px;
        text-align: center;
    }
    .blog-header h1 {
        font-size: 40px;
        margin-bottom: 16px;
    }
    .blog-header p {
        color: var(--gray);
        font-size: 18px;
    }
    .blog-section {
        padding: 80px 0;
    }
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 32px;
        margin-bottom: 48px;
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
    .blog-meta {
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
    .pagination-wrapper {
        margin-top: 48px;
    }
    .pagination {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .page-item {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 48px;
        height: 48px;
        padding: 0 16px;
        border-radius: 16px;
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }
    a.page-item {
        background-color: var(--white);
        border: 1px solid var(--border);
        color: var(--dark);
    }
    a.page-item:hover {
        background-color: var(--primary-light);
        border-color: var(--primary-light);
        color: var(--primary-dark);
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(var(--primary-rgb), 0.08);
    }
    span.page-item.active {
        background-color: var(--primary);
        border: 1px solid var(--primary);
        color: var(--white);
    }
    span.page-item.disabled {
        background-color: var(--bg-soft);
        border: 1px solid var(--border);
        color: var(--gray-light);
        cursor: not-allowed;
    }
    .empty-state {
        text-align: center;
        padding: 60px 0;
        color: var(--gray);
    }
</style>

<div class="blog-header">
    <div class="container">
        @if(isset($category))
            <h1>Kategori: {{ $category->name }}</h1>
            <p>{{ $category->description ?? 'Menampilkan artikel dengan kategori ' . $category->name }}</p>
        @else
            <h1>Blog & Artikel</h1>
            <p>Informasi dan tips seputar kesehatan serta air mineral alami.</p>
        @endif
    </div>
</div>

<div class="blog-section">
    <div class="container">
        @if($posts->count() > 0)
            <div class="blog-grid">
                @foreach($posts as $post)
                <div class="blog-card">
                    <div class="blog-img">
                        @if($post->category)
                            <div class="blog-badge">{{ $post->category->name }}</div>
                        @endif
                        @if($post->featured_image)
                            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
                        @else
                            <div class="blog-img-placeholder">
                                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            {{ $post->published_at->format('d M Y') }}
                        </div>
                        <h3 class="blog-title">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                        </h3>
                        <div class="blog-excerpt">
                            {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 100) }}
                        </div>
                        <div>
                            <a href="{{ route('blog.show', $post->slug) }}" class="blog-readmore">
                                Baca Selengkapnya
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="pagination-wrapper">
                {{ $posts->links('vendor.pagination.barujari') }}
            </div>
        @else
            <div class="empty-state">
                <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 16px; display: block; color: var(--gray-light);"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <h3>Belum ada artikel</h3>
                <p>Nantikan artikel menarik dari kami segera.</p>
            </div>
        @endif
    </div>
</div>
@endsection
