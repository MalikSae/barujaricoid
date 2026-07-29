<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = Sitemap::create()
            ->add(
                Url::create(url('/'))
                    ->setPriority(1.0)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            )
            ->add(
                Url::create(url('/blog'))
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
            );

        // Published posts only (status=published AND published_at <= now)
        Post::published()
            ->select('slug', 'updated_at')
            ->orderBy('published_at', 'desc')
            ->each(function (Post $post) use ($sitemap) {
                $sitemap->add(
                    Url::create(route('blog.show', $post->slug))
                        ->setLastModificationDate($post->updated_at)
                        ->setPriority(0.6)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                );
            });

        // Categories with at least 1 published post
        Category::whereHas('posts', function ($query) {
            $query->where('status', 'published')
                  ->where('published_at', '<=', now());
        })
            ->select('slug')
            ->each(function (Category $category) use ($sitemap) {
                $sitemap->add(
                    Url::create(route('blog.category', $category->slug))
                        ->setPriority(0.5)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                );
            });

        return $sitemap->toResponse(request());
    }
}
