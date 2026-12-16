<?php

namespace App\Support;

use Illuminate\Support\Str;

class WorksCatalog
{
    /** @return list<array{slug: string, label: string}> */
    public static function tabs(): array
    {
        return [
            ['slug' => 'all', 'label' => 'all works'],
            ['slug' => 'architecture', 'label' => 'architecture'],
            ['slug' => 'construction', 'label' => 'construction'],
            ['slug' => 'exhibition', 'label' => 'exhibition design'],
            ['slug' => 'interior', 'label' => 'interior design'],
            ['slug' => 'sustainable', 'label' => 'sustainable design'],
            ['slug' => 'urban', 'label' => 'urban design'],
        ];
    }

    /** @return list<array<string, mixed>> */
    public static function projects(): array
    {
        $images = self::trailImages();
        $fallback = asset('images/about.avif');

        $definitions = [
            ['title' => 'haven collective', 'category' => 'architecture', 'year' => '2023', 'location' => 'jakarta, indonesia'],
            ['title' => 'valle estates', 'category' => 'urban', 'year' => '2022', 'location' => 'bandung, indonesia'],
            ['title' => 'casa verde', 'category' => 'interior', 'year' => '2024', 'location' => 'bali, indonesia'],
            ['title' => 'horizon tower', 'category' => 'architecture', 'year' => '2024', 'location' => 'surabaya, indonesia'],
            ['title' => 'residensi kalimantan', 'category' => 'architecture', 'year' => '2021', 'location' => 'pontianak, indonesia'],
            ['title' => 'rumah sakit regional', 'category' => 'construction', 'year' => '2020', 'location' => 'pontianak, indonesia'],
            ['title' => 'gedung perkantoran', 'category' => 'construction', 'year' => '2023', 'location' => 'jakarta, indonesia'],
            ['title' => 'fasilitas publik', 'category' => 'urban', 'year' => '2022', 'location' => 'semarang, indonesia'],
            ['title' => 'bangunan budaya', 'category' => 'exhibition', 'year' => '2021', 'location' => 'yogyakarta, indonesia'],
            ['title' => 'hotel boutique', 'category' => 'interior', 'year' => '2024', 'location' => 'ubud, indonesia'],
            ['title' => 'ruang komersial', 'category' => 'sustainable', 'year' => '2023', 'location' => 'medan, indonesia'],
            ['title' => 'interior hunian', 'category' => 'interior', 'year' => '2022', 'location' => 'pontianak, indonesia'],
        ];

        return collect($definitions)
            ->values()
            ->map(function (array $item, int $index) use ($images, $fallback): array {
                $image = $images[$index] ?? $fallback;
                $gallery = [
                    $images[$index] ?? $fallback,
                    $images[($index + 1) % max(count($images), 1)] ?? $fallback,
                    $images[($index + 2) % max(count($images), 1)] ?? $fallback,
                    $images[($index + 3) % max(count($images), 1)] ?? $fallback,
                    $images[($index + 4) % max(count($images), 1)] ?? $fallback,
                ];

                $categoryLabel = self::categoryLabel($item['category']);
                $info =
                    'inisiatif hunian yang meredefinisi kehidupan kompak di kota padat — menyeimbangkan keterjangkauan, fleksibilitas, dan desain berbasis komunitas.';

                return [
                    'slug' => Str::slug($item['title']),
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'category_label' => $categoryLabel,
                    'subtitle' => strtolower($categoryLabel).' / '.$item['year'],
                    'year' => $item['year'],
                    'location' => $item['location'],
                    'location_display' => collect(explode(',', $item['location']))
                        ->map(fn (string $part): string => Str::title(trim($part)))
                        ->implode(', '),
                    'image' => $image,
                    'hero_image' => $image,
                    'gallery' => $gallery,
                    'services' => collect(self::servicesListFor($item['category']))
                        ->map(fn (string $service): string => Str::title($service))
                        ->all(),
                    'client' => Str::title($item['title']),
                    'credits' => 'Images generated with AI and sourced from stock and free resources.',
                    'info' => $info,
                ];
            })
            ->all();
    }

    public static function findBySlug(string $slug): ?array
    {
        foreach (self::projects() as $project) {
            if ($project['slug'] === $slug) {
                return $project;
            }
        }

        return null;
    }

    public static function previous(string $slug): ?array
    {
        $projects = self::projects();

        foreach ($projects as $index => $project) {
            if ($project['slug'] !== $slug) {
                continue;
            }

            return $projects[$index - 1] ?? null;
        }

        return null;
    }

    public static function next(string $slug): ?array
    {
        $projects = self::projects();

        foreach ($projects as $index => $project) {
            if ($project['slug'] !== $slug) {
                continue;
            }

            return $projects[$index + 1] ?? null;
        }

        return null;
    }

    /** @return list<array<string, mixed>> */
    public static function forTab(string $slug): array
    {
        if ($slug === 'all') {
            return self::projects();
        }

        return array_values(array_filter(
            self::projects(),
            fn (array $project): bool => $project['category'] === $slug,
        ));
    }

    /** @return list<string> */
    private static function trailImages(): array
    {
        $dir = public_path('images/hero-hover');
        $paths = glob($dir.'/*') ?: [];

        return collect($paths)
            ->filter(fn (string $path): bool => is_file($path))
            ->sort()
            ->map(fn (string $path): string => asset('images/hero-hover/'.basename($path)))
            ->values()
            ->all();
    }

    private static function categoryLabel(string $category): string
    {
        return match ($category) {
            'exhibition' => 'exhibition design',
            'interior' => 'interior design',
            'sustainable' => 'sustainable design',
            'urban' => 'urban design',
            default => $category,
        };
    }

    /** @return list<string> */
    private static function servicesListFor(string $category): array
    {
        return match ($category) {
            'construction' => ['construction', 'architecture'],
            'interior' => ['interior design', 'FF+E'],
            'exhibition' => ['exhibition design', 'interior design'],
            'sustainable' => ['sustainable design', 'architecture'],
            'urban' => ['urban design', 'construction'],
            default => ['architecture', 'interior design'],
        };
    }
}
