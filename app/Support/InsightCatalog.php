<?php

namespace App\Support;

use Illuminate\Support\Str;

class InsightCatalog
{
    /** @return list<string> */
    public static function images(): array
    {
        $dir = public_path('images/hero-hover');
        $paths = glob($dir.'/*') ?: [];

        $images = collect($paths)
            ->filter(fn (string $path): bool => is_file($path))
            ->sort()
            ->map(fn (string $path): string => asset('images/hero-hover/'.basename($path)))
            ->values()
            ->all();

        if ($images === []) {
            $images = [asset('images/about.avif')];
        }

        return $images;
    }

    /** @return list<array<string, mixed>> */
    public static function posts(): array
    {
        $images = self::images();
        $fallback = asset('images/about.avif');

        return collect(self::definitions())
            ->values()
            ->map(function (array $item, int $index) use ($images, $fallback): array {
                $image = $images[$index] ?? $fallback;

                return [
                    'slug' => Str::slug($item['title']),
                    'title' => $item['title'],
                    'headline' => $item['headline'],
                    'date' => $item['date'],
                    'subtitle' => $item['subtitle'],
                    'image' => $image,
                    'hero_image' => $image,
                    'intro' => $item['intro'],
                    'sections' => self::defaultSections(),
                    'meta_left' => $item['meta_left'],
                    'meta_right' => $item['meta_right'],
                ];
            })
            ->all();
    }

    public static function findBySlug(string $slug): ?array
    {
        foreach (self::posts() as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    public static function previous(string $slug): ?array
    {
        $posts = self::posts();

        foreach ($posts as $index => $post) {
            if ($post['slug'] !== $slug) {
                continue;
            }

            return $posts[$index - 1] ?? null;
        }

        return null;
    }

    public static function next(string $slug): ?array
    {
        $posts = self::posts();

        foreach ($posts as $index => $post) {
            if ($post['slug'] !== $slug) {
                continue;
            }

            return $posts[$index + 1] ?? null;
        }

        return null;
    }

    /** @return array{primary: string, secondary: string} */
    public static function featuredImages(): array
    {
        $images = self::images();
        $fallback = asset('images/about.avif');

        return [
            'primary' => $images[0] ?? $fallback,
            'secondary' => $images[1] ?? $fallback,
        ];
    }

    /** @return list<array<string, string>> */
    private static function defaultSections(): array
    {
        return [
            [
                'heading' => 'apa makna adaptabilitas dalam arsitektur?',
                'body' => 'arsitektur adaptif menghadirkan fleksibilitas terprogram — memungkinkan ruang berevolusi sejalan perubahan fungsi, iklim, dan perilaku manusia tanpa kehilangan karakter tempat.',
            ],
            [
                'heading' => 'merancang dengan empati dan pandangan ke depan',
                'body' => 'kami merancang dari perspektif manusia: bagaimana orang bergerak, berinteraksi, dan merasa aman. setiap keputusan didasarkan pada ritme harian dan hubungan emosional dengan lingkungan.',
            ],
            [
                'heading' => 'membentuk lingkungan yang tangguh di masa depan',
                'body' => 'proyek kami menggabungkan ketahanan iklim, efisiensi sumber daya, dan estetika yang bermakna — menciptakan bangunan yang dapat bertahan dan tetap relevan seiring waktu.',
            ],
        ];
    }

    /** @return list<array<string, string>> */
    private static function definitions(): array
    {
        $intro =
            'di asia raya, kami melihat arsitektur sebagai dialog antara manusia, budaya, dan lingkungan — di mana setiap ruang menjadi kanvas bagi inovasi dan keberlanjutan.';

        return [
            [
                'title' => 'lorong cahaya',
                'headline' => 'ruang adaptif: arsitektur',
                'date' => 'may 13, 2024',
                'subtitle' => '05.2024',
                'intro' => $intro,
                'meta_left' => 'arsitektur / studi',
                'meta_right' => 'konstruksi / may 13, 2024',
            ],
            [
                'title' => 'horizon tower',
                'headline' => 'horizon tower: vertikalitas kota',
                'date' => 'apr 02, 2024',
                'subtitle' => '04.2024',
                'intro' => $intro,
                'meta_left' => 'arsitektur / proyek',
                'meta_right' => 'urban / apr 02, 2024',
            ],
            [
                'title' => 'casa verde',
                'headline' => 'casa verde: hunian berhijau',
                'date' => 'mar 18, 2024',
                'subtitle' => '03.2024',
                'intro' => $intro,
                'meta_left' => 'interior / riset',
                'meta_right' => 'hunian / mar 18, 2024',
            ],
            [
                'title' => 'valle estates',
                'headline' => 'valle estates: lanskap peri-urban',
                'date' => 'feb 09, 2024',
                'subtitle' => '02.2024',
                'intro' => $intro,
                'meta_left' => 'urban / studi',
                'meta_right' => 'perencanaan / feb 09, 2024',
            ],
            [
                'title' => 'ruang komunal',
                'headline' => 'ruang komunal: titik temu kota',
                'date' => 'jan 21, 2024',
                'subtitle' => '01.2024',
                'intro' => $intro,
                'meta_left' => 'publik / studi',
                'meta_right' => 'komunal / jan 21, 2024',
            ],
            [
                'title' => 'material jujur',
                'headline' => 'material jujur: tekstur waktu',
                'date' => 'dec 04, 2023',
                'subtitle' => '12.2023',
                'intro' => $intro,
                'meta_left' => 'material / esai',
                'meta_right' => 'detail / dec 04, 2023',
            ],
            [
                'title' => 'hunian kompak',
                'headline' => 'hunian kompak: hidup di kota padat',
                'date' => 'nov 11, 2023',
                'subtitle' => '11.2023',
                'intro' => $intro,
                'meta_left' => 'hunian / riset',
                'meta_right' => 'interior / nov 11, 2023',
            ],
            [
                'title' => 'arsitektur tropis',
                'headline' => 'arsitektur tropis: angin dan naungan',
                'date' => 'oct 27, 2023',
                'subtitle' => '10.2023',
                'intro' => $intro,
                'meta_left' => 'iklim / studi',
                'meta_right' => 'arsitektur / oct 27, 2023',
            ],
            [
                'title' => 'kota dan bayangan',
                'headline' => 'kota dan bayangan: membaca lorong',
                'date' => 'sep 08, 2023',
                'subtitle' => '09.2023',
                'intro' => $intro,
                'meta_left' => 'urban / esai',
                'meta_right' => 'fotografi / sep 08, 2023',
            ],
            [
                'title' => 'interior tenang',
                'headline' => 'interior tenang: ruang untuk bernapas',
                'date' => 'aug 19, 2023',
                'subtitle' => '08.2023',
                'intro' => $intro,
                'meta_left' => 'interior / studi',
                'meta_right' => 'wellbeing / aug 19, 2023',
            ],
            [
                'title' => 'fasilitas publik',
                'headline' => 'fasilitas publik: akses untuk semua',
                'date' => 'jul 06, 2023',
                'subtitle' => '07.2023',
                'intro' => $intro,
                'meta_left' => 'publik / proyek',
                'meta_right' => 'inklusif / jul 06, 2023',
            ],
            [
                'title' => 'masterplan barat',
                'headline' => 'masterplan barat: kota yang tumbuh',
                'date' => 'jun 14, 2023',
                'subtitle' => '06.2023',
                'intro' => $intro,
                'meta_left' => 'perencanaan / studi',
                'meta_right' => 'regional / jun 14, 2023',
            ],
        ];
    }
}
