<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Phpml\Clustering\KMeans;
use App\Models\DBD;
use App\Models\Malaria;

class Clustering extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cube-transparent';
    protected static string $view = 'filament.pages.clustering';
    protected static ?string $navigationGroup = 'Analisis Data';
    protected static ?string $title = 'Metode Clustering';
    protected static ?string $navigationLabel = 'Clustering';
    protected static ?int $navigationSort = 6;

    public $hasilCluster = [];
    public $jumlahCluster = 3;
    public $errorMessage = null;
    public $totalData = 0;
    public $statistikDetail = [];
    public $rekomendasiKebijakan = [];
    public $tahunAktif = null;
    
    // Tambahan untuk evaluasi clustering
    public $elbowData = [];
    public $silhouetteScore = 0;
    public $optimalK = 3;
    public $showEvaluation = false;

    public function mount(): void
    {
        $this->lakukanClustering();
        $this->hitungEvaluasiClustering();
    }

    public function updatedJumlahCluster($value): void
    {
        $this->lakukanClustering();
        $this->hitungEvaluasiClustering();
    }

    public function hitungEvaluasiClustering(): void
    {
        try {
            $this->elbowData = [];
            $this->silhouetteScore = 0;

            // Ambil data seperti di lakukanClustering()
            $dbdData = DBD::select('kabupaten_kota', DB::raw('SUM(jumlah_kasus) as total_dbd'))
                ->groupBy('kabupaten_kota')
                ->get()
                ->keyBy('kabupaten_kota');

            $malariaData = Malaria::select('kabupaten_kota', DB::raw('SUM(jumlah_kasus) as total_malaria'))
                ->groupBy('kabupaten_kota')
                ->get()
                ->keyBy('kabupaten_kota');

            $semuaKabupaten = $dbdData->keys()->merge($malariaData->keys())->unique();
            $this->totalData = $semuaKabupaten->count();

            if ($this->totalData < 2) {
                return;
            }

            $dataGabungan = [];
            foreach ($semuaKabupaten as $kabupaten) {
                $dataGabungan[] = [
                    'kabupaten_kota' => $kabupaten,
                    'total_dbd' => (float) ($dbdData[$kabupaten]->total_dbd ?? 0),
                    'total_malaria' => (float) ($malariaData[$kabupaten]->total_malaria ?? 0),
                ];
            }

            // Normalisasi data
            $samples = [];
            foreach ($dataGabungan as $data) {
                $maxDBD = max(array_column($dataGabungan, 'total_dbd'));
                $maxMalaria = max(array_column($dataGabungan, 'total_malaria'));
                
                $dbdNormalized = $maxDBD > 0 ? $data['total_dbd'] / $maxDBD : 0;
                $malariaNormalized = $maxMalaria > 0 ? $data['total_malaria'] / $maxMalaria : 0;
                
                $samples[] = [$dbdNormalized, $malariaNormalized];
            }

            // 1. Hitung WCSS (Within-Cluster Sum of Squares) untuk metode Elbow
            $maxK = min(10, $this->totalData);
            for ($k = 2; $k <= $maxK; $k++) {
                $kmeans = new KMeans($k);
                $clusters = $kmeans->cluster($samples);
                
                $wcss = $this->hitungWCSS($samples, $clusters);
                $this->elbowData[] = [
                    'k' => $k,
                    'wcss' => $wcss,
                    'silhouette' => $this->hitungSilhouetteScore($samples, $clusters)
                ];
            }

            // 2. Tentukan K optimal dengan metode Elbow
            $this->optimalK = $this->tentukanOptimalK($this->elbowData);

            // 3. Hitung Silhouette Score untuk clustering saat ini
            $kmeansCurrent = new KMeans($this->jumlahCluster);
            $clustersCurrent = $kmeansCurrent->cluster($samples);
            $this->silhouetteScore = $this->hitungSilhouetteScore($samples, $clustersCurrent);

        } catch (\Exception $e) {
            // Silent fail untuk evaluasi
        }
    }

    /**
     * Hitung Within-Cluster Sum of Squares (WCSS)
     */
    private function hitungWCSS(array $samples, array $clusters): float
    {
        $wcss = 0.0;
        
        foreach ($clusters as $clusterId => $clusterSamples) {
            // Hitung centroid cluster
            $centroid = $this->hitungCentroid($clusterSamples);
            
            // Hitung sum of squares untuk cluster ini
            foreach ($clusterSamples as $sample) {
                $distance = $this->hitungJarakEuclidean($sample, $centroid);
                $wcss += pow($distance, 2);
            }
        }
        
        return $wcss;
    }

    /**
     * Hitung Silhouette Score untuk evaluasi kualitas clustering
     */
    private function hitungSilhouetteScore(array $samples, array $clusters): float
    {
        $totalSilhouette = 0.0;
        $totalSamples = 0;

        // Mapping samples ke cluster mereka
        $sampleToCluster = [];
        foreach ($clusters as $clusterId => $clusterSamples) {
            foreach ($clusterSamples as $sample) {
                $sampleIndex = $this->cariIndexSample($samples, $sample);
                if ($sampleIndex !== false) {
                    $sampleToCluster[$sampleIndex] = $clusterId;
                }
            }
        }

        // Hitung silhouette untuk setiap sample
        foreach ($sampleToCluster as $sampleIndex => $clusterId) {
            $a = $this->hitungJarakRataRataIntraCluster($samples[$sampleIndex], $clusters[$clusterId]);
            $b = $this->hitungJarakRataRataInterCluster($samples[$sampleIndex], $clusters, $clusterId);
            
            $silhouette = $b > $a ? ($b - $a) / max($a, $b) : 0;
            $totalSilhouette += $silhouette;
            $totalSamples++;
        }

        return $totalSamples > 0 ? $totalSilhouette / $totalSamples : 0;
    }

    /**
     * Hitung jarak rata-rata intra-cluster (a(i))
     */
    private function hitungJarakRataRataIntraCluster(array $sample, array $clusterSamples): float
    {
        $totalDistance = 0.0;
        $count = 0;

        foreach ($clusterSamples as $otherSample) {
            if ($sample !== $otherSample) {
                $totalDistance += $this->hitungJarakEuclidean($sample, $otherSample);
                $count++;
            }
        }

        return $count > 0 ? $totalDistance / $count : 0;
    }

    /**
     * Hitung jarak rata-rata inter-cluster (b(i))
     */
    private function hitungJarakRataRataInterCluster(array $sample, array $clusters, int $currentClusterId): float
    {
        $minAverageDistance = PHP_FLOAT_MAX;

        foreach ($clusters as $clusterId => $clusterSamples) {
            if ($clusterId !== $currentClusterId) {
                $totalDistance = 0.0;
                foreach ($clusterSamples as $otherSample) {
                    $totalDistance += $this->hitungJarakEuclidean($sample, $otherSample);
                }
                
                $averageDistance = count($clusterSamples) > 0 ? $totalDistance / count($clusterSamples) : PHP_FLOAT_MAX;
                $minAverageDistance = min($minAverageDistance, $averageDistance);
            }
        }

        return $minAverageDistance;
    }

    /**
     * Hitung centroid dari sekumpulan samples
     */
    private function hitungCentroid(array $samples): array
    {
        if (empty($samples)) {
            return [0, 0];
        }

        $dimensions = count($samples[0]);
        $centroid = array_fill(0, $dimensions, 0.0);

        foreach ($samples as $sample) {
            foreach ($sample as $dim => $value) {
                $centroid[$dim] += $value;
            }
        }

        foreach ($centroid as $dim => $value) {
            $centroid[$dim] = $value / count($samples);
        }

        return $centroid;
    }

    /**
     * Hitung jarak Euclidean antara dua titik
     */
    private function hitungJarakEuclidean(array $point1, array $point2): float
    {
        $sum = 0.0;
        foreach ($point1 as $i => $value) {
            $sum += pow($value - $point2[$i], 2);
        }
        return sqrt($sum);
    }

    /**
     * Tentukan K optimal menggunakan metode Elbow
     */
    private function tentukanOptimalK(array $elbowData): int
    {
        if (count($elbowData) < 2) {
            return 3;
        }

        // Hitung penurunan WCSS
        $reductions = [];
        for ($i = 1; $i < count($elbowData); $i++) {
            $reduction = $elbowData[$i-1]['wcss'] - $elbowData[$i]['wcss'];
            $reductions[] = $reduction;
        }

        // Cari titik elbow (dimana penurunan mulai melambat)
        $optimalK = 3; // default
        $maxReduction = 0;
        
        for ($i = 0; $i < count($reductions); $i++) {
            if ($i > 0 && $reductions[$i] < $reductions[$i-1] * 0.6) {
                $optimalK = $elbowData[$i]['k'];
                break;
            }
            
            if ($reductions[$i] > $maxReduction) {
                $maxReduction = $reductions[$i];
                $optimalK = $elbowData[$i]['k'] + 1;
            }
        }

        return min($optimalK, 6); // Batasi maksimal 6 cluster
    }

    public function gunakanKOptimal(): void
    {
        $this->jumlahCluster = $this->optimalK;
        $this->lakukanClustering();
        $this->hitungEvaluasiClustering();
    }

    public function lakukanClustering(): void
    {
        try {
            $this->errorMessage = null;
            
            if ($this->jumlahCluster < 2 || $this->jumlahCluster > 10) {
                throw new \InvalidArgumentException('Jumlah cluster harus antara 2 dan 10');
            }

            // 1. Ambil data DBD - SESUAI DENGAN MODEL
            $dbdData = DBD::select('kabupaten_kota', DB::raw('SUM(jumlah_kasus) as total_dbd'))
                ->groupBy('kabupaten_kota')
                ->get()
                ->keyBy('kabupaten_kota');

            // 2. Ambil data Malaria - SESUAI DENGAN MODEL
            $malariaData = Malaria::select('kabupaten_kota', DB::raw('SUM(jumlah_kasus) as total_malaria'))
                ->groupBy('kabupaten_kota')
                ->get()
                ->keyBy('kabupaten_kota');

            // 3. Gabungkan data dari kedua tabel
            $semuaKabupaten = $dbdData->keys()->merge($malariaData->keys())->unique();
            $this->totalData = $semuaKabupaten->count();

            if ($this->totalData < $this->jumlahCluster) {
                throw new \InvalidArgumentException(
                    "Jumlah data ({$this->totalData}) kurang dari jumlah cluster ({$this->jumlahCluster}). " .
                    "Tidak dapat melakukan clustering."
                );
            }

            $dataGabungan = [];
            foreach ($semuaKabupaten as $kabupaten) {
                $dataGabungan[] = [
                    'kabupaten_kota' => $kabupaten,
                    'total_dbd' => (float) ($dbdData[$kabupaten]->total_dbd ?? 0),
                    'total_malaria' => (float) ($malariaData[$kabupaten]->total_malaria ?? 0),
                ];
            }

            // 4. Normalisasi data untuk clustering yang lebih baik
            $samples = [];
            $sampleInfo = [];
            
            foreach ($dataGabungan as $index => $data) {
                // Normalisasi data dengan min-max scaling (0-1)
                $maxDBD = max(array_column($dataGabungan, 'total_dbd'));
                $maxMalaria = max(array_column($dataGabungan, 'total_malaria'));
                
                $dbdNormalized = $maxDBD > 0 ? $data['total_dbd'] / $maxDBD : 0;
                $malariaNormalized = $maxMalaria > 0 ? $data['total_malaria'] / $maxMalaria : 0;
                
                $samples[] = [$dbdNormalized, $malariaNormalized];
                $sampleInfo[] = [
                    'index' => $index,
                    'kabupaten' => $data['kabupaten_kota'],
                    'dbd' => $data['total_dbd'],
                    'malaria' => $data['total_malaria'],
                    'dbd_normalized' => $dbdNormalized,
                    'malaria_normalized' => $malariaNormalized
                ];
            }

            // 5. Jalankan algoritma K-Means
            $kmeans = new KMeans($this->jumlahCluster);
            $clusteredGroups = $kmeans->cluster($samples);

            // 6. Proses hasil clustering
            $hasilAkhir = [];
            
            foreach ($clusteredGroups as $clusterId => $clusterSamples) {
                foreach ($clusterSamples as $sample) {
                    $foundIndex = $this->cariIndexSample($samples, $sample);
                    
                    if ($foundIndex !== false && isset($sampleInfo[$foundIndex])) {
                        $info = $sampleInfo[$foundIndex];
                        
                        $hasilAkhir[] = [
                            'kabupaten' => $info['kabupaten'],
                            'kasus_dbd' => $info['dbd'],
                            'kasus_malaria' => $info['malaria'],
                            'dbd_normalized' => $info['dbd_normalized'],
                            'malaria_normalized' => $info['malaria_normalized'],
                            'cluster' => $clusterId + 1,
                        ];
                    }
                }
            }

            usort($hasilAkhir, fn($a, $b) => $a['cluster'] <=> $b['cluster']);

            $this->hasilCluster = $hasilAkhir;
            
            // Generate statistik detail dan rekomendasi
            $this->generateStatistikDetail();
            $this->generateRekomendasiKebijakan();

        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
            $this->hasilCluster = [];
            $this->statistikDetail = [];
            $this->rekomendasiKebijakan = [];
        }
    }

    private function cariIndexSample(array $samples, array $targetSample): int|false
    {
        $tolerance = 0.0001;
        
        foreach ($samples as $index => $sample) {
            if (count($sample) === count($targetSample)) {
                $match = true;
                foreach ($sample as $i => $value) {
                    if (abs($value - $targetSample[$i]) > $tolerance) {
                        $match = false;
                        break;
                    }
                }
                if ($match) {
                    return $index;
                }
            }
        }
        
        return false;
    }

    /**
     * Generate statistik cluster yang lebih detail
     */
    private function generateStatistikDetail(): void
    {
        $statistik = [];
        
        foreach ($this->hasilCluster as $data) {
            $cluster = $data['cluster'];
            if (!isset($statistik[$cluster])) {
                $statistik[$cluster] = [
                    'jumlah_daerah' => 0,
                    'daerah' => [],
                    'total_dbd' => 0,
                    'total_malaria' => 0,
                    'rata_dbd' => 0,
                    'rata_malaria' => 0,
                    'min_dbd' => PHP_FLOAT_MAX,
                    'max_dbd' => PHP_FLOAT_MIN,
                    'min_malaria' => PHP_FLOAT_MAX,
                    'max_malaria' => PHP_FLOAT_MIN,
                    'std_dev_dbd' => 0,
                    'std_dev_malaria' => 0,
                    'kepadatan_dbd' => 0, // Kasus per daerah
                    'kepadatan_malaria' => 0, // Kasus per daerah
                ];
            }
            
            $statistik[$cluster]['jumlah_daerah']++;
            $statistik[$cluster]['daerah'][] = $data['kabupaten'];
            $statistik[$cluster]['total_dbd'] += $data['kasus_dbd'];
            $statistik[$cluster]['total_malaria'] += $data['kasus_malaria'];
            
            // Update min/max
            $statistik[$cluster]['min_dbd'] = min($statistik[$cluster]['min_dbd'], $data['kasus_dbd']);
            $statistik[$cluster]['max_dbd'] = max($statistik[$cluster]['max_dbd'], $data['kasus_dbd']);
            $statistik[$cluster]['min_malaria'] = min($statistik[$cluster]['min_malaria'], $data['kasus_malaria']);
            $statistik[$cluster]['max_malaria'] = max($statistik[$cluster]['max_malaria'], $data['kasus_malaria']);
        }
        
        // Hitung rata-rata, standard deviation, dan kepadatan
        foreach ($statistik as $cluster => &$stats) {
            if ($stats['jumlah_daerah'] > 0) {
                $stats['rata_dbd'] = $stats['total_dbd'] / $stats['jumlah_daerah'];
                $stats['rata_malaria'] = $stats['total_malaria'] / $stats['jumlah_daerah'];
                $stats['kepadatan_dbd'] = $stats['total_dbd'] / $stats['jumlah_daerah'];
                $stats['kepadatan_malaria'] = $stats['total_malaria'] / $stats['jumlah_daerah'];
                
                // Hitung standard deviation
                $variance_dbd = 0;
                $variance_malaria = 0;
                
                foreach ($this->hasilCluster as $data) {
                    if ($data['cluster'] == $cluster) {
                        $variance_dbd += pow($data['kasus_dbd'] - $stats['rata_dbd'], 2);
                        $variance_malaria += pow($data['kasus_malaria'] - $stats['rata_malaria'], 2);
                    }
                }
                
                $stats['std_dev_dbd'] = sqrt($variance_dbd / $stats['jumlah_daerah']);
                $stats['std_dev_malaria'] = sqrt($variance_malaria / $stats['jumlah_daerah']);
            }
        }
        
        $this->statistikDetail = $statistik;
    }

    /**
     * Generate rekomendasi kebijakan berdasarkan karakteristik cluster
     */
    private function generateRekomendasiKebijakan(): void
    {
        $rekomendasi = [];
        
        foreach ($this->statistikDetail as $clusterId => $stats) {
            $rekomendasi[$clusterId] = $this->generateRekomendasiUntukCluster($clusterId, $stats);
        }
        
        $this->rekomendasiKebijakan = $rekomendasi;
    }

    private function generateRekomendasiUntukCluster(int $clusterId, array $stats): array
    {
        $rataDBD = $stats['rata_dbd'];
        $rataMalaria = $stats['rata_malaria'];
        $totalDaerah = $stats['jumlah_daerah'];
        
        // Tentukan tingkat keparahan berdasarkan persentil
        $semuaDataDBD = array_column($this->hasilCluster, 'kasus_dbd');
        $semuaDataMalaria = array_column($this->hasilCluster, 'kasus_malaria');
        
        sort($semuaDataDBD);
        sort($semuaDataMalaria);
        
        $percentile75DBD = $semuaDataDBD[ceil(0.75 * count($semuaDataDBD)) - 1] ?? 0;
        $percentile75Malaria = $semuaDataMalaria[ceil(0.75 * count($semuaDataMalaria)) - 1] ?? 0;

        $rekomendasi = [
            'judul' => '',
            'karakteristik' => '',
            'prioritas' => '',
            'tingkat_keparahan' => '',
            'intervensi_utama' => [],
            'intervensi_pendukung' => [],
            'target' => '',
            'indikator_keberhasilan' => [],
            'sumber_daya_dibutuhkan' => []
        ];

        // Analisis berdasarkan tingkat keparahan
        $isDBDTinggi = $rataDBD > $percentile75DBD;
        $isMalariaTinggi = $rataMalaria > $percentile75Malaria;

        if ($isDBDTinggi && $isMalariaTinggi) {
            $rekomendasi['judul'] = "Daerah Endemis Ganda Prioritas Tinggi";
            $rekomendasi['karakteristik'] = "Daerah dengan kasus DBD dan Malaria sangat tinggi (above 75th percentile), memerlukan intervensi intensif dan terintegrasi";
            $rekomendasi['prioritas'] = "Sangat Tinggi";
            $rekomendasi['tingkat_keparahan'] = "Kritis";
            $rekomendasi['intervensi_utama'] = [
                "Program pengendalian vektor terintegrasi DBD-Malaria",
                "Fogging fokus dan distribusi kelambu bersamaan",
                "Posko terpadu surveilans ganda penyakit",
                "Penanganan outbreak response team"
            ];
            $rekomendasi['intervensi_pendukung'] = [
                "Koordinasi lintas sektor (Kesehatan, PU, Lingkungan Hidup)",
                "Penganggaran khusus daerah endemis ganda",
                "Pelatihan tenaga kesehatan terintegrasi",
                "Sistem early warning outbreak"
            ];
            $rekomendasi['sumber_daya_dibutuhkan'] = [
                "Tim khusus DBD-Malaria",
                "Anggaran khusus outbreak",
                "Logistik terintegrasi",
                "Alat diagnostik lengkap"
            ];
            
        } elseif ($isDBDTinggi && !$isMalariaTinggi) {
            $rekomendasi['judul'] = "Daerah Fokus DBD Intensif";
            $rekomendasi['karakteristik'] = "Daerah dengan kasus DBD sangat tinggi (above 75th percentile), kemungkinan area urban dengan kepadatan penduduk tinggi dan sanitasi kurang optimal";
            $rekomendasi['prioritas'] = "Tinggi";
            $rekomendasi['tingkat_keparahan'] = "Tinggi";
            $rekomendasi['intervensi_utama'] = [
                "Intensifikasi PSN (Pemberantasan Sarang Nyamuk) 3M Plus",
                "Fogging fokus di area hotspot DBD berkala",
                "Pembagian larvasida dan abate gratis massal",
                "Sistem kewaspadaan dini DBD dengan threshold rendah"
            ];
            $rekomendasi['intervensi_pendukung'] = [
                "Gerakan Jumat Bersih masyarakat",
                "Pemantauan Jentik Berkala (PJB) intensif",
                "Edukasi melalui kader kesehatan door-to-door",
                "Pengelolaan lingkungan permukiman"
            ];
            $rekomendasi['sumber_daya_dibutuhkan'] = [
                "Mesin fogging memadai",
                "Larvasida dan abate",
                "Tenaga PJB terlatih",
                "Material edukasi"
            ];
            
        } elseif (!$isDBDTinggi && $isMalariaTinggi) {
            $rekomendasi['judul'] = "Daerah Fokus Malaria Intensif";
            $rekomendasi['karakteristik'] = "Daerah dengan kasus Malaria sangat tinggi (above 75th percentile), kemungkinan area rural dengan kondisi geografis spesifik dan akses terbatas";
            $rekomendasi['prioritas'] = "Tinggi";
            $rekomendasi['tingkat_keparahan'] = "Tinggi";
            $rekomendasi['intervensi_utama'] = [
                "Distribusi kelambu berinsektisida massal (≥95% cakupan)",
                "Pengobatan malaria aktif dan pasif intensif",
                "Pemantauan vektor malaria dengan insecticide resistance monitoring",
                "Program pencegahan penularan lintas daerah endemis"
            ];
            $rekomendasi['intervensi_pendukung'] = [
                "Penyuluhan tentang pencegahan gigitan nyamuk intensif",
                "Kemitraan dengan sektor perkebunan/kehutanan",
                "Penguatan sistem rujukan kasus malaria",
                "Surveilans epidemiologi spesifik lokasi"
            ];
            $rekomendasi['sumber_daya_dibutuhkan'] = [
                "Kelambu berinsektisida",
                "Obat malaria adequate supply",
                "Alat diagnostik RDT/mikroskop",
                "Transportasi surveilans"
            ];
            
        } else {
            // Analisis untuk cluster dengan kasus rendah-menengah
            $rataTotal = ($rataDBD + $rataMalaria) / 2;
            $thresholdRendah = min($semuaDataDBD) + (max($semuaDataDBD) - min($semuaDataDBD)) * 0.25;
            
            if ($rataTotal < $thresholdRendah) {
                $rekomendasi['judul'] = "Daerah Pengendalian Optimal";
                $rekomendasi['karakteristik'] = "Daerah dengan kasus DBD dan Malaria relatif rendah, fokus pada maintainance, pencegahan, dan kapasitas respons cepat";
                $rekomendasi['prioritas'] = "Sedang";
                $rekomendasi['tingkat_keparahan'] = "Rendah";
                $rekomendasi['intervensi_utama'] = [
                    "Program maintainance pencegahan berkelanjutan",
                    "Surveilans aktif dan sistem respons cepat",
                    "Pemantauan faktor risiko lingkungan berkala",
                    "Kapasitas respons wabah terlatih"
                ];
                $rekomendasi['sumber_daya_dibutuhkan'] = [
                    "Sistem surveilans aktif",
                    "Tim respons cepat",
                    "Dana cadangan outbreak"
                ];
            } else {
                $rekomendasi['judul'] = "Daerah Pengendalian Menengah";
                $rekomendasi['karakteristik'] = "Daerah dengan kasus DBD dan Malaria menengah, perlu peningkatan intervensi preventif";
                $rekomendasi['prioritas'] = "Sedang";
                $rekomendasi['tingkat_keparahan'] = "Menengah";
                $rekomendasi['intervensi_utama'] = [
                    "Peningkatan cakupan intervensi dasar",
                    "Penguatan surveilans berbasis masyarakat",
                    "Intervensi spesifik lokasi berdasarkan analisis risiko",
                    "Peningkatan kapasitas deteksi dini"
                ];
                $rekomendasi['sumber_daya_dibutuhkan'] = [
                    "Peningkatan kapasitas surveilans",
                    "Material intervensi preventif",
                    "Pelatihan tenaga"
                ];
            }
            
            $rekomendasi['intervensi_pendukung'] = [
                "Dokumentasi dan replikasi best practices",
                "Penguatan sistem kewaspadaan komunitas",
                "Program sekolah/masjid sehat",
                "Kemitraan dengan sektor swasta"
            ];
        }

        $rekomendasi['target'] = "Penurunan 25-50% kasus dalam 6-12 bulan untuk penyakit dominan";
        $rekomendasi['indikator_keberhasilan'] = [
            "Penurunan angka kesakitan ≥25%",
            "Peningkatan cakupan intervensi ≥80%",
            "Peningkatan pengetahuan masyarakat ≥30%",
            "Penurunan angka positif rate surveilans",
            "Peningkatan kapasitas deteksi dini"
        ];

        return $rekomendasi;
    }

    /**
     * Getter untuk statistik sederhana (kompatibilitas)
     */
    public function getStatistikClusterProperty(): array
    {
        $statistik = [];
        
        foreach ($this->hasilCluster as $data) {
            $cluster = $data['cluster'];
            if (!isset($statistik[$cluster])) {
                $statistik[$cluster] = [
                    'jumlah' => 0,
                    'total_dbd' => 0,
                    'total_malaria' => 0,
                ];
            }
            
            $statistik[$cluster]['jumlah']++;
            $statistik[$cluster]['total_dbd'] += $data['kasus_dbd'];
            $statistik[$cluster]['total_malaria'] += $data['kasus_malaria'];
        }
        
        return $statistik;
    }

    /**
     * Analisis tambahan untuk skripsi - bisa digunakan untuk bab analisis
     */
    public function getAnalisisUntukSkripsi(): array
    {
        return [
            'total_cluster' => $this->jumlahCluster,
            'total_data' => $this->totalData,
            'metode_clustering' => 'K-Means dengan normalisasi min-max',
            'fitur_clustering' => ['DBD Normalized', 'Malaria Normalized'],
            'algoritma' => 'PHP-ML KMeans',
            'iterasi' => 'Otomatis hingga konvergen',
            'silhouette_score' => round($this->silhouetteScore, 4),
            'optimal_k_rekomendasi' => $this->optimalK,
            'evaluasi_dilakukan' => !empty($this->elbowData)
        ];
    }
}