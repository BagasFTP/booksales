<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    private $books = [
        [
            'title' => 'Kerajaan Awan',
            'description' => 'Kisah epik tentang seorang gadis muda yang menemukan takdirnya di dunia fantasi penuh sihir dan naga.',
            'price' => 65000,
            'stock' => 12,
            'cover_photo' => 'kerajaan_awan.jpg',
            'genre_id' => 1, // Fantasi
            'author_id' => 1,
        ],
        [
            'title' => 'Bayangan di Balik Jendela',
            'description' => 'Seorang detektif muda menyelidiki serangkaian kasus misterius di kota yang tampak tenang namun menyimpan rahasia gelap.',
            'price' => 58000,
            'stock' => 8,
            'cover_photo' => 'bayangan_jendela.jpg',
            'genre_id' => 2, // Misteri
            'author_id' => 2,
        ],
        [
            'title' => 'Langit Tanpa Bintang',
            'description' => 'Drama emosional tentang perjuangan seorang ibu tunggal menghadapi kenyataan pahit dan harapan baru.',
            'price' => 49000,
            'stock' => 15,
            'cover_photo' => 'langit_tanpa_bintang.jpg',
            'genre_id' => 3, // Drama
            'author_id' => 3,
        ],
        [
            'title' => 'Orbit Terakhir',
            'description' => 'Petualangan kru luar angkasa dalam misi penyelamatan bumi dari ancaman teknologi buatan manusia sendiri.',
            'price' => 72000,
            'stock' => 9,
            'cover_photo' => 'orbit_terakhir.jpg',
            'genre_id' => 4, // Ilmiah (Sci-Fi)
            'author_id' => 4,
        ],
        [
            'title' => 'Jejak Sang Penakluk',
            'description' => 'Novel sejarah yang mengisahkan perjalanan seorang panglima besar dalam menegakkan kejayaan kerajaannya.',
            'price' => 60000,
            'stock' => 11,
            'cover_photo' => 'jejak_sang_penakluk.jpg',
            'genre_id' => 5, // Sejarah
            'author_id' => 5,
        ],
    ];

    public function getBooks()
    {
        return $this->books;
    }
}
