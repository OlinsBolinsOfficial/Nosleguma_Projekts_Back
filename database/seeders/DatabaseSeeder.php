<?php

namespace Database\Seeders;

use App\Models\Track;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Administrators', 'password' => 'parole123']
        );

        $samples = [
            ['Rīta migla', 'Paraugu grupa', '#2f5d8a', 262],
            ['Vakara vilciens', 'Demo ansamblis', '#8a2f5d', 330],
            ['Jūras vējš', 'Testa koris', '#2f7a5a', 392],
        ];

        foreach ($samples as $i => [$title, $artist, $color, $hz]) {
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='400' height='400'>"
                ."<rect width='400' height='400' fill='$color'/>"
                ."<circle cx='200' cy='200' r='120' fill='#ffcc33'/></svg>";
            Storage::disk('public')->put("cover/sample$i.svg", $svg);
            Storage::disk('public')->put("audio/sample$i.wav", $this->tone($hz));

            Track::updateOrCreate(['title' => $title], [
                'artist' => $artist,
                'description' => 'Parauga ieraksts ar īsu signāla toni.',
                'cover_path' => "cover/sample$i.svg",
                'audio_path' => "audio/sample$i.wav",
            ]);
        }
    }

    
    private function tone(int $hz): string
    {
        $rate = 8000;
        $samples = '';
        for ($n = 0; $n < $rate * 2; $n++) {
            $samples .= pack('v', (int) (6000 * sin(2 * M_PI * $hz * $n / $rate)) & 0xFFFF);
        }
        $size = strlen($samples);

        return 'RIFF'.pack('V', 36 + $size).'WAVEfmt '
            .pack('VvvVVvv', 16, 1, 1, $rate, $rate * 2, 2, 16)
            .'data'.pack('V', $size).$samples;
    }
}
