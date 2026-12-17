<?php

namespace App\Support;

class ExpertiseCatalog
{
    public static function heroImage(): string
    {
        return asset('images/about.avif');
    }

    /** @return list<string> */
    public static function trailImages(): array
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

    /** @return list<array{title: string, body: string, image: string}> */
    public static function services(): array
    {
        $images = self::trailImages();
        $fallback = asset('images/about.avif');

        $definitions = [
            [
                'title' => 'arsitektur',
                'body' => 'penyusunan bangunan end-to-end, dari masterplan hingga dokumentasi konstruksi.',
            ],
            [
                'title' => 'konstruksi',
                'body' => 'peningkatan tapak yang menyelaraskan konsep desain dengan realisasi di lapangan.',
            ],
            [
                'title' => 'desain pameran',
                'body' => 'lingkungan bercerita untuk promosi dan pengalaman publik sementara.',
            ],
            [
                'title' => 'desain interior',
                'body' => 'perincian material, pencahayaan, dan furnitur agar setiap ruang terasa utuh dan bermakna.',
            ],
            [
                'title' => 'desain berkelanjutan',
                'body' => 'strategi efisiensi energi dan sirkular dengan dampak sosial jangka panjang.',
            ],
            [
                'title' => 'desain perkotaan',
                'body' => 'kerangka skala kota yang menghubungkan kawasan, mobilitas, dan kehidupan komunitas.',
            ],
        ];

        return collect($definitions)
            ->values()
            ->map(fn (array $item, int $index): array => [
                ...$item,
                'image' => $images[$index] ?? $fallback,
            ])
            ->all();
    }

    /** @return list<array{title: string, image: string}> */
    public static function sectors(): array
    {
        $images = self::trailImages();
        $fallback = asset('images/about.avif');
        $imageOffset = 6;

        $titles = [
            'kantor',
            'hospitality',
            'hunian',
            'pendidikan',
            'ritel',
        ];

        return collect($titles)
            ->values()
            ->map(fn (string $title, int $index): array => [
                'title' => $title,
                'image' => $images[$imageOffset + $index] ?? $images[$index] ?? $fallback,
            ])
            ->all();
    }
}
