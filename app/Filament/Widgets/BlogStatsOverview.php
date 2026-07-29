<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BlogStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Artikel', Post::count())
                ->description('Semua artikel')
                ->icon('heroicon-o-document-text')
                ->color('primary'),

            Stat::make('Artikel Published', Post::where('status', 'published')->where('published_at', '<=', now())->count())
                ->description('Sudah tayang di blog')
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Artikel Draft', Post::where('status', 'draft')->count())
                ->description('Belum dipublikasikan')
                ->icon('heroicon-o-pencil-square')
                ->color('warning'),

            Stat::make('Kategori', Category::count())
                ->description(Category::withCount('posts')->get()->sum('posts_count') . ' total post tercakup')
                ->icon('heroicon-o-tag')
                ->color('info'),
        ];
    }
}
