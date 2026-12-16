<?php

namespace App\Support;

class ExpertiseCatalog
{
    public static function heroImage(): string
    {
        return asset('images/about.avif');
    }

    /** @return list<array{title: string, body: string}> */
    public static function services(): array
    {
        return [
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
    }

    /** @return list<string> */
    public static function sectors(): array
    {
        return [
            'kantor',
            'hospitality',
            'hunian',
            'pendidikan',
            'ritel',
        ];
    }
}