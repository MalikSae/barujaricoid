<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;
use App\Models\Tag;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'test@barujari.co.id')->first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin',
                'email' => 'test@barujari.co.id',
                'password' => bcrypt('password'),
            ]);
        }

        $cat1 = Category::create([
            'name' => 'Tips Kesehatan',
            'slug' => Str::slug('Tips Kesehatan'),
            'description' => 'Artikel tentang kesehatan tubuh dan hidrasi.',
        ]);

        $cat2 = Category::create([
            'name' => 'Info Produk',
            'slug' => Str::slug('Info Produk'),
            'description' => 'Informasi seputar produk Barujari.',
        ]);

        $tag = Tag::create([
            'name' => 'Air Mineral',
            'slug' => Str::slug('Air Mineral'),
        ]);

        for ($i = 1; $i <= 9; $i++) {
            $post = Post::create([
                'title' => 'Manfaat Air Mineral Alami Bagian ' . $i,
                'slug' => Str::slug('Manfaat Air Mineral Alami Bagian ' . $i),
                'excerpt' => 'Ini adalah kutipan singkat untuk artikel manfaat air mineral alami bagian ' . $i . '.',
                'content' => '<p>Air mineral sangat penting bagi tubuh. Ini adalah konten artikel bagian ' . $i . ' dengan penjelasan lengkap mengenai hidrasi yang sehat. Air mineral Barujari bersumber dari mata air asli pegunungan.</p><p>Minumlah air yang cukup setiap hari untuk menjaga konsentrasi dan kesehatan ginjal Anda.</p>',
                'category_id' => $i % 2 === 0 ? $cat2->id : $cat1->id,
                'author_id' => $admin->id,
                'status' => 'published',
                'published_at' => Carbon::now()->subDays($i),
            ]);
            $post->tags()->attach($tag->id);
        }

        $draftPost = Post::create([
            'title' => 'Artikel Draft Rahasia',
            'slug' => Str::slug('Artikel Draft Rahasia'),
            'excerpt' => 'Ini adalah draft yang belum dipublikasikan.',
            'content' => '<p>Konten rahasia yang masih dalam penulisan.</p>',
            'category_id' => $cat1->id,
            'author_id' => $admin->id,
            'status' => 'draft',
            'published_at' => null,
        ]);
        $draftPost->tags()->attach($tag->id);
    }
}
