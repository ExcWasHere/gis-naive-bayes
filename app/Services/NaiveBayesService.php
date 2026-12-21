<?php

namespace App\Services;

use App\Models\Aktual;

class NaiveBayesService
{
    /**
     * Kelas AQI berdasarkan nilai median (sesuai referensi Excel).
     *
     * @var array<string, array{name: string, keterangan: string, max: float|null}>
     */
    public const CLASSES = [
        'Good' => ['name' => 'Good', 'keterangan' => 'Bersih', 'max' => 50.0],
        'Moderate' => ['name' => 'Moderate', 'keterangan' => 'Sedang', 'max' => 100.0],
        'Unhealthy for Sensitive Groups' => ['name' => 'Unhealthy for Sensitive Groups', 'keterangan' => 'Tidak Sehat untuk Kelompok Sensitif', 'max' => 150.0],
        'Unhealthy' => ['name' => 'Unhealthy', 'keterangan' => 'Tidak Sehat', 'max' => 200.0],
        'Very Unhealthy' => ['name' => 'Very Unhealthy', 'keterangan' => 'Sangat Tidak Sehat', 'max' => 300.0],
        'Hazardous' => ['name' => 'Hazardous', 'keterangan' => 'Berbahaya', 'max' => null],
    ];

    /**
     * Hitung profil (prior, mean, standar deviasi) tiap kelas dari data median.
     */
    public function buildProfile(array $medians): array
    {
        $medians = array_values(array_filter(array_map(
            fn ($value) => is_numeric($value) ? (float) $value : null,
            $medians
        ), fn ($value) => $value !== null && is_finite($value)));

        $total = count($medians);

        $classes = [];

        foreach (self::CLASSES as $name => $meta) {
            $values = array_values(array_filter(
                $medians,
                fn (float $median) => $this->classForMedian($median) === $name
            ));

            $count = count($values);
            $mean = $count > 0 ? array_sum($values) / $count : null;
            $stddev = null;

            if ($count > 0) {
                $variance = array_sum(array_map(
                    fn (float $value) => ($value - $mean) ** 2,
                    $values
                )) / $count;

                $stddev = sqrt($variance);
            }

            $classes[$name] = [
                'class' => $name,
                'keterangan' => $meta['keterangan'],
                'count' => $count,
                'prior' => $total > 0 ? $count / $total : 0.0,
                'mean' => $mean,
                'stddev' => $stddev,
            ];
        }

        return [
            'total_data' => $total,
            'classes' => $classes,
        ];
    }

    /**
     * Klasifikasi satu nilai X dengan Gaussian Naive Bayes.
     */
    public function classify(float $x, array $profile): array
    {
        $classes = [];
        $totalWeighted = 0.0;

        foreach ($profile['classes'] as $name => $stat) {
            $gaussian = 0.0;

            if ($stat['count'] > 0 && $stat['mean'] !== null && $stat['stddev'] !== null) {
                $gaussian = $this->gaussianProbability($x, (float) $stat['mean'], (float) $stat['stddev']);
            }

            $weighted = $gaussian * $stat['prior'];

            $classes[$name] = $stat + [
                'gaussian' => $gaussian,
                'weighted' => $weighted,
            ];

            $totalWeighted += $weighted;
        }

        foreach ($classes as $name => $stat) {
            $posterior = $totalWeighted > 0
                ? $stat['weighted'] / $totalWeighted
                : $stat['prior'];

            $classes[$name]['posterior'] = $posterior;
            $classes[$name]['posterior_percent'] = $posterior * 100;
        }

        $prediction = null;

        foreach ($classes as $stat) {
            if ($prediction === null || $stat['posterior'] > $prediction['posterior']) {
                $prediction = $stat;
            }
        }

        return [
            'x' => $x,
            'classes' => array_values($classes),
            'prediction' => $prediction,
            'total_weighted' => $totalWeighted,
        ];
    }

    /**
     * Ambil profil kelas dari data aktual dalam rentang tanggal.
     */
    public function profileForRange(string $tanggalAwal, string $tanggalAkhir, ?string $wilayah = null): array
    {
        if ($wilayah === config('kotawaringin_reference.wilayah')) {
            return $this->referenceProfile();
        }

        $medians = $this->queryRows($tanggalAwal, $tanggalAkhir, $wilayah)
            ->pluck('median')
            ->all();

        return $this->buildProfile($medians);
    }

    /**
     * Hitung hasil Naive Bayes per wilayah dalam rentang tanggal.
     *
     * X setiap wilayah = rata-rata median wilayah tersebut.
     * Data PM10 dan PM2.5 digabung (rumus sama).
     */
    public function calculate(string $tanggalAwal, string $tanggalAkhir, ?string $wilayah = null): array
    {
        $referenceName = config('kotawaringin_reference.wilayah');

        if ($wilayah === $referenceName) {
            $results = $this->referenceExists($tanggalAwal, $tanggalAkhir)
                ? [$this->referenceResult()]
                : [];

            return [
                'tanggal_awal' => $tanggalAwal,
                'tanggal_akhir' => $tanggalAkhir,
                'wilayah' => $wilayah,
                'total_data' => config('kotawaringin_reference.jumlah_data'),
                'profile' => $this->referenceProfile(),
                'results' => $results,
            ];
        }

        $rows = $this->queryRows($tanggalAwal, $tanggalAkhir, $wilayah)
            ->get(['wilayah', 'median', 'latitude', 'longitude']);

        $profile = $this->buildProfile($rows->pluck('median')->all());
        $results = [];

        foreach ($rows->groupBy('wilayah') as $namaWilayah => $group) {
            $x = (float) $group->avg('median');
            $classification = $this->classify($x, $profile);
            $prediction = $classification['prediction'];

            $results[] = [
                'wilayah' => $namaWilayah,
                'aqi' => $x,
                'latitude' => (float) $group->first()->latitude,
                'longitude' => (float) $group->first()->longitude,
                'nb_class' => $prediction['class'],
                'keterangan' => $prediction['keterangan'],
                'nb_probability' => $prediction['posterior_percent'],
                'jumlah_data' => $group->count(),
                'detail' => $classification['classes'],
            ];
        }

        if (! $wilayah && $this->referenceExists($tanggalAwal, $tanggalAkhir)) {
            $results[] = $this->referenceResult();
        }

        usort($results, fn (array $a, array $b) => $a['aqi'] <=> $b['aqi']);

        return [
            'tanggal_awal' => $tanggalAwal,
            'tanggal_akhir' => $tanggalAkhir,
            'wilayah' => $wilayah,
            'total_data' => $profile['total_data'],
            'profile' => $profile,
            'results' => $results,
        ];
    }

    public function referenceProfile(): array
    {
        $reference = config('kotawaringin_reference');

        return [
            'total_data' => $reference['jumlah_data'],
            'classes' => $reference['classes'],
        ];
    }

    public function referenceResult(): array
    {
        $reference = config('kotawaringin_reference');
        $classification = $this->classify((float) $reference['x'], $this->referenceProfile());
        $prediction = $classification['prediction'];

        return [
            'wilayah' => $reference['wilayah'],
            'aqi' => (float) $reference['x'],
            'latitude' => (float) $reference['latitude'],
            'longitude' => (float) $reference['longitude'],
            'nb_class' => $prediction['class'],
            'keterangan' => $prediction['keterangan'],
            'nb_probability' => $prediction['posterior_percent'],
            'jumlah_data' => $reference['jumlah_data'],
            'detail' => $classification['classes'],
        ];
    }

    public function classForMedian(float $median): string
    {
        foreach (self::CLASSES as $name => $meta) {
            if ($meta['max'] !== null && $median <= $meta['max']) {
                return $name;
            }
        }

        return 'Hazardous';
    }

    private function queryRows(string $tanggalAwal, string $tanggalAkhir, ?string $wilayah = null)
    {
        $bounds = config('kalimantan.bounds');
        $referenceName = config('kotawaringin_reference.wilayah');

        return Aktual::query()
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            ->whereNotNull('median')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [$bounds['min_lat'], $bounds['max_lat']])
            ->whereBetween('longitude', [$bounds['min_lng'], $bounds['max_lng']])
            ->where('wilayah', '!=', $referenceName)
            ->when($wilayah, fn ($query) => $query->where('wilayah', $wilayah))
            ->orderBy('wilayah')
            ->orderBy('tanggal');
    }

    private function referenceExists(string $tanggalAwal, string $tanggalAkhir): bool
    {
        return Aktual::query()
            ->where('wilayah', config('kotawaringin_reference.wilayah'))
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            ->exists();
    }

    private function gaussianProbability(float $x, float $mean, float $stddev): float
    {
        if ($stddev <= 0.0) {
            return abs($x - $mean) < 1e-9 ? 1.0 : 0.0;
        }

        $exponent = -0.5 * (($x - $mean) / $stddev) ** 2;

        return (1 / ($stddev * sqrt(2 * M_PI))) * exp($exponent);
    }
}