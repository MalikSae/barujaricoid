<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MorePostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'test@barujari.co.id')->first();
        if (!$admin) {
            $admin = User::first();
        }

        $categories = Category::all();
        if ($categories->isEmpty()) {
            return;
        }

        $titles = [
            'Pentingnya Hidrasi Saat Cuaca Panas',
            'Bagaimana Air Mineral Membantu Pencernaan',
            'Tanda-tanda Tubuh Kekurangan Cairan',
            'Manfaat Minum Air Putih Sebelum Tidur',
            'Menjaga Stamina dengan Mineral Alami',
            'Mengapa Kualitas Air Minum Itu Penting',
            'Tips Menjaga Konsentrasi Saat Bekerja',
            'Kandungan Mineral dalam Air Pegunungan',
            'Mitos dan Fakta Seputar Hidrasi',
            'Waktu Terbaik untuk Minum Air',
            'Air Mineral untuk Kesehatan Kulit',
            'Cara Membiasakan Minum 8 Gelas Sehari',
            'Pengaruh Air Minum Terhadap Kualitas Tidur'
        ];

        foreach ($titles as $index => $title) {
            Post::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'excerpt' => 'Mengetahui lebih dalam tentang ' . strtolower($title) . ' untuk kesehatan sehari-hari.',
                'content' => '<p>Air mineral sangat berperan penting untuk tubuh. Artikel mengenai <strong>' . strtolower($title) . '</strong> ini menjelaskan mengapa kita harus memperhatikan asupan cairan kita setiap harinya. Pastikan Anda selalu memilih air mineral berkualitas yang berasal dari mata air pegunungan.</p><p>Tetap terhidrasi adalah kunci tubuh yang bugar.</p>',
                'category_id' => $categories[$index % $categories->count()]->id,
                'author_id' => $admin->id,
                'status' => 'published',
                'published_at' => Carbon::now()->subDays($index + 10)->subHours(rand(1, 12)),
            ]);
        }
    }
}
