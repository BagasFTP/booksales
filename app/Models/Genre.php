<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    private $genres = [
        [
            'id' => 1,
            'genre' => 'Fantasi',
            'description' => 'Cerita yang mengangkat dunia imajiner dengan unsur sihir, makhluk mistis, dan petualangan epik.'
        ],
        [
            'id' => 2,
            'genre' => 'Misteri',
            'description' => 'Kisah yang berfokus pada pemecahan teka-teki atau kejahatan dengan alur penuh kejutan.'
        ],
        [
            'id' => 3,
            'genre' => 'Drama',
            'description' => 'Cerita yang menggambarkan konflik emosional dan hubungan antar karakter secara mendalam.'
        ],
        [
            'id' => 4,
            'genre' => 'Ilmiah (Sci-Fi)',
            'description' => 'Fiksi ilmiah yang mengangkat teknologi, luar angkasa, dan kemungkinan masa depan manusia.'
        ],
        [
            'id' => 5,
            'genre' => 'Sejarah',
            'description' => 'Kisah yang berlatar masa lampau dan terinspirasi oleh peristiwa sejarah nyata.'
        ],
    ];

    public function getGenres()
    {
        return $this->genres;
    }
}
