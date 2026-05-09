<x-filament::page>
    <div class="space-y-6">
        {{-- Header dengan Gradient --}}
        <div class="bg-gradient-to-r from-[#541212] to-[#0F0E0E] rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold mb-2 text-black">Analisis Clustering K-Means</h1>
                    <p class="text-black/90">
                        Pengelompokan daerah berdasarkan pola penyebaran DBD dan Malaria di Kalimantan Barat
                    </p>
                </div>
                <div class="text-right">
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg px-4 py-2 border border-white/20">
                        <p class="text-sm opacity-90 text-black">Total Data</p>
                        <p class="text-xl font-bold text-black">{{ $this->totalData }} Daerah</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Konfigurasi Interaktif --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Card Konfigurasi --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Konfigurasi Clustering
                    </h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="jumlahCluster" class="block text-sm font-medium text-gray-700 mb-2">
                                Jumlah Cluster (K)
                            </label>
                            <div class="flex items-center space-x-4">
                                <input
                                    type="range"
                                    id="jumlahCluster"
                                    wire:model="jumlahCluster"
                                    wire:change="lakukanClustering"
                                    min="2"
                                    max="6"
                                    class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer slider"
                                >
                                <span class="text-lg font-bold text-blue-600 min-w-8 text-center">{{ $this->jumlahCluster }}</span>
                            </div>
                            <div class="flex justify-between text-xs text-gray-500 mt-1">
                                <span>2</span>
                                <span>3</span>
                                <span>4</span>
                                <span>5</span>
                                <span>6</span>
                            </div>
                        </div>

                        <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-sm font-medium text-green-800">Status Clustering</span>
                            </div>
                            @if(count($this->hasilCluster) > 0)
                                <p class="text-xs text-green-700 mt-1">
                                    ✅ Berhasil mengelompokkan {{ count($this->hasilCluster) }} Kota/Kabupaten ke dalam {{ $this->jumlahCluster }} cluster.
                                </p>
                            @else
                                <p class="text-xs text-green-700 mt-1">⏳ Menunggu konfigurasi clustering...</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Stats & Evaluasi --}}
            <div class="lg:col-span-2">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @if(count($this->statistikCluster) > 0)
                        @foreach($this->statistikCluster as $clusterId => $stats)
                            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4 hover-lift">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600">Cluster {{ $clusterId }}</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $stats['jumlah'] }} Daerah</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500">Total Kasus</p>
                                        <p class="text-sm font-semibold">{{ number_format($stats['total_dbd'] + $stats['total_malaria']) }}</p>
                                    </div>
                                </div>
                                <div class="mt-2 flex space-x-2">
                                    <x-filament::badge color="danger">
                                        DBD: {{ number_format($stats['total_dbd']) }}
                                    </x-filament::badge>
                                    <x-filament::badge color="info">
                                        Malaria: {{ number_format($stats['total_malaria']) }}
                                    </x-filament::badge>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Placeholder cards when no data -->
                        @for($i = 1; $i <= 3; $i++)
                            <div class="bg-gray-100 rounded-xl p-4 animate-pulse">
                                <div class="h-4 bg-gray-300 rounded w-1/2 mb-2"></div>
                                <div class="h-6 bg-gray-300 rounded w-3/4 mb-2"></div>
                                <div class="flex space-x-2">
                                    <div class="h-4 bg-gray-300 rounded w-1/3"></div>
                                    <div class="h-4 bg-gray-300 rounded w-1/3"></div>
                                </div>
                            </div>
                        @endfor
                    @endif
                </div>

                {{-- Informasi Evaluasi --}}
                @if($this->silhouetteScore > 0)
                    <div class="mt-4 bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="text-center">
                                    <div class="text-xs text-gray-500">Silhouette Score</div>
                                    <div class="text-xl font-bold {{ $this->silhouetteScore > 0.5 ? 'text-green-600' : ($this->silhouetteScore > 0.25 ? 'text-yellow-600' : 'text-red-600') }}">
                                        {{ number_format($this->silhouetteScore, 3) }}
                                    </div>
                                </div>
                                <div class="h-8 w-px bg-gray-300"></div>
                                <div class="text-center">
                                    <div class="text-xs text-gray-500">K yang Digunakan</div>
                                    <div class="text-xl font-bold text-blue-600">{{ $this->jumlahCluster }}</div>
                                </div>
                                <div class="h-8 w-px bg-gray-300"></div>
                                <div class="text-center">
                                    <div class="text-xs text-gray-500">K Optimal</div>
                                    <div class="text-xl font-bold text-purple-600">{{ $this->optimalK }}</div>
                                </div>
                            </div>
                            @if($this->optimalK != $this->jumlahCluster)
                                <button 
                                    wire:click="gunakanKOptimal"
                                    class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-purple-700 hover:to-blue-700 transition-all duration-300 shadow-md hover:shadow-lg"
                                >
                                    🎯 Gunakan K={{ $this->optimalK }}
                                </button>
                            @else
                                <x-filament::badge color="success">
                                    ✅ K Optimal Terpakai
                                </x-filament::badge>
                            @endif
                        </div>
                        <div class="mt-2 text-xs text-gray-600">
                            @if($this->silhouetteScore > 0.7)
                                <span class="text-green-600">✅ Struktur cluster sangat kuat dan terdefinisi dengan baik</span>
                            @elseif($this->silhouetteScore > 0.5)
                                <span class="text-green-600">✅ Struktur cluster cukup baik</span>
                            @elseif($this->silhouetteScore > 0.25)
                                <span class="text-yellow-600">⚠️ Struktur cluster dapat ditingkatkan</span>
                            @else
                                <span class="text-red-600">❌ Struktur cluster lemah, pertimbangkan untuk mengubah jumlah cluster</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Pesan Error --}}
        @if ($this->errorMessage)
            <div class="bg-red-50 border border-red-200 rounded-2xl p-4 transform transition-all duration-300 hover:scale-[1.02]">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-red-800">Error dalam Clustering</h3>
                        <p class="text-sm text-red-700 mt-1">{{ $this->errorMessage }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Statistik Detail dengan Tabs --}}
        @if (count($this->statistikDetail) > 0)
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="border-b border-gray-200">
                    <nav class="flex -mb-px">
                        <button class="tab-button active py-4 px-6 text-sm font-medium text-center border-b-2 border-blue-500 text-blue-600 bg-blue-50 transition-all duration-300 flex items-center"
                                data-tab="statistik">
                            📊 Statistik Detail
                        </button>
                        <button class="tab-button py-4 px-6 text-sm font-medium text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-all duration-300 flex items-center"
                                data-tab="rekomendasi">
                            🌟 Rekomendasi Kebijakan
                        </button>
                        <button class="tab-button py-4 px-6 text-sm font-medium text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-all duration-300 flex items-center"
                                data-tab="data">
                            📋 Data Lengkap
                        </button>
                    </nav>
                </div>

                {{-- Tab Content: Statistik --}}
                <div class="tab-content active p-6" id="statistik-tab">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach ($this->statistikDetail as $clusterId => $stats)
                            <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition-all duration-300 bg-white">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-bold text-gray-800">Cluster {{ $clusterId }}</h3>
                                    <x-filament::badge>
                                        {{ $stats['jumlah_daerah'] }} Daerah
                                    </x-filament::badge>
                                </div>

                                {{-- Progress Bars --}}
                                <div class="space-y-4">
                                    <div>
                                        <div class="flex justify-between text-sm mb-1">
                                            <span class="font-medium text-gray-700">Kasus DBD</span>
                                            <span class="text-gray-600">{{ number_format($stats['total_dbd']) }} kasus</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-red-500 h-2 rounded-full transition-all duration-1000 ease-out" 
                                                 style="width: {{ min(($stats['total_dbd'] / max(array_column($this->statistikDetail, 'total_dbd'))) * 100, 100) }}%"></div>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Rata: {{ number_format($stats['rata_dbd'], 1) }} | Min: {{ number_format($stats['min_dbd']) }} | Max: {{ number_format($stats['max_dbd']) }}
                                        </div>
                                    </div>

                                    <div>
                                        <div class="flex justify-between text-sm mb-1">
                                            <span class="font-medium text-gray-700">Kasus Malaria</span>
                                            <span class="text-gray-600">{{ number_format($stats['total_malaria']) }} kasus</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-500 h-2 rounded-full transition-all duration-1000 ease-out" 
                                                 style="width: {{ min(($stats['total_malaria'] / max(array_column($this->statistikDetail, 'total_malaria'))) * 100, 100) }}%"></div>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Rata: {{ number_format($stats['rata_malaria'], 1) }} | Min: {{ number_format($stats['min_malaria']) }} | Max: {{ number_format($stats['max_malaria']) }}
                                        </div>
                                    </div>
                                </div>

                                {{-- Statistik Tambahan --}}
                                <div class="grid grid-cols-2 gap-3 mt-4 text-xs">
                                    <div class="bg-gray-50 rounded p-2 text-center">
                                        <div class="text-gray-600">Std Dev DBD</div>
                                        <div class="font-semibold text-gray-800">{{ number_format($stats['std_dev_dbd'], 1) }}</div>
                                    </div>
                                    <div class="bg-gray-50 rounded p-2 text-center">
                                        <div class="text-gray-600">Std Dev Malaria</div>
                                        <div class="font-semibold text-gray-800">{{ number_format($stats['std_dev_malaria'], 1) }}</div>
                                    </div>
                                </div>

                                {{-- Daerah List --}}
                                <div class="mt-4">
                                    <p class="text-sm font-medium text-gray-700 mb-2">Daerah dalam Cluster:</p>
                                    <div class="flex flex-wrap gap-1">
                                        @foreach(array_slice($stats['daerah'], 0, 5) as $daerah)
                                            <x-filament::badge size="sm" color="gray">
                                                {{ $daerah }}
                                            </x-filament::badge>
                                        @endforeach
                                        @if(count($stats['daerah']) > 5)
                                            <x-filament::badge size="sm" color="light">
                                                +{{ count($stats['daerah']) - 5 }} lainnya
                                            </x-filament::badge>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Tab Content: Rekomendasi --}}
                <div class="tab-content p-6 hidden" id="rekomendasi-tab">
                    <div class="space-y-6">
                        @foreach ($this->rekomendasiKebijakan as $clusterId => $rekomendasi)
                            <div class="border border-gray-200 rounded-2xl p-5 bg-white transform transition-all duration-300 hover:translate-x-1">
                                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between mb-4">
                                    <div class="flex-1">
                                        <div class="flex items-center flex-wrap gap-2 mb-2">
                                            <h3 class="text-xl font-bold text-gray-800">{{ $rekomendasi['judul'] }}</h3>
                                            <x-filament::badge 
                                                :color="$rekomendasi['prioritas'] == 'Sangat Tinggi' ? 'danger' : 
                                                       ($rekomendasi['prioritas'] == 'Tinggi' ? 'warning' : 
                                                       ($rekomendasi['prioritas'] == 'Sedang' ? 'primary' : 'success'))">
                                                ⚡ {{ $rekomendasi['prioritas'] }}
                                            </x-filament::badge>
                                        </div>
                                        <p class="text-gray-700 leading-relaxed">{{ $rekomendasi['karakteristik'] }}</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                    {{-- Intervensi Utama --}}
                                    <div class="bg-gray-50 rounded-xl p-4">
                                        <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            Intervensi Utama
                                        </h4>
                                        <ul class="space-y-2">
                                            @foreach($rekomendasi['intervensi_utama'] as $intervensi)
                                                <li class="flex items-start text-sm text-gray-700">
                                                    <span class="text-green-500 mr-2 mt-1">•</span>
                                                    {{ $intervensi }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    {{-- Intervensi Pendukung --}}
                                    <div class="bg-gray-50 rounded-xl p-4">
                                        <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                                            <svg class="w-4 h-4 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            Intervensi Pendukung
                                        </h4>
                                        <ul class="space-y-2">
                                            @foreach($rekomendasi['intervensi_pendukung'] as $intervensi)
                                                <li class="flex items-start text-sm text-gray-700">
                                                    <span class="text-blue-500 mr-2 mt-1">•</span>
                                                    {{ $intervensi }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    {{-- Target & Sumber Daya --}}
                                    <div class="bg-gray-50 rounded-xl p-4">
                                        <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                                            <svg class="w-4 h-4 text-purple-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            Target & Sumber Daya
                                        </h4>
                                        <div class="space-y-3">
                                            <div>
                                                <p class="text-xs text-gray-500">Target</p>
                                                <p class="text-sm font-medium text-gray-800">{{ $rekomendasi['target'] }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500">Sumber Daya</p>
                                                <div class="flex flex-wrap gap-1 mt-1">
                                                    @foreach(array_slice($rekomendasi['sumber_daya_dibutuhkan'] ?? [], 0, 3) as $sumberdaya)
                                                        <x-filament::badge size="xs" color="light">
                                                            {{ $sumberdaya }}
                                                        </x-filament::badge>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Indikator Keberhasilan --}}
                                <div class="mt-4 bg-gray-50 rounded-xl p-4">
                                    <h4 class="font-semibold text-gray-800 mb-2">📈 Indikator Keberhasilan</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                        @foreach($rekomendasi['indikator_keberhasilan'] as $indikator)
                                            <div class="flex items-center text-sm text-gray-700">
                                                <svg class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                {{ $indikator }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Tab Content: Data Lengkap --}}
                <div class="tab-content p-6 hidden" id="data-tab">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-800">📋 Data Lengkap Hasil Clustering</h3>
                        <x-filament::badge color="gray">
                            Total: {{ count($this->hasilCluster) }} Data
                        </x-filament::badge>
                    </div>
                    
                    <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kabupaten/Kota</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kasus DBD</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kasus Malaria</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cluster</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($this->hasilCluster as $index => $hasil)
                                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-medium text-gray-900">{{ $hasil['kabupaten'] }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                                <div class="flex items-center">
                                                    <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                                    {{ number_format($hasil['kasus_dbd']) }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                                <div class="flex items-center">
                                                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                                    {{ number_format($hasil['kasus_malaria']) }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                                {{ number_format($hasil['kasus_dbd'] + $hasil['kasus_malaria']) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <x-filament::badge 
                                                    :color="match($hasil['cluster']) {
                                                        1 => 'danger',
                                                        2 => 'warning', 
                                                        3 => 'success',
                                                        4 => 'info',
                                                        default => 'primary'
                                                    }">
                                                    Cluster {{ $hasil['cluster'] }}
                                                </x-filament::badge>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Empty State --}}
        @if (count($this->hasilCluster) === 0 && !$this->errorMessage)
            <div class="text-center py-12">
                <div class="max-w-md mx-auto">
                    <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">Belum ada data clustering</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        Atur jumlah cluster dan lakukan analisis untuk melihat hasil clustering.
                    </p>
                </div>
            </div>
        @endif
    </div>

    {{-- JavaScript untuk Interaktivitas --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab System
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    
                    // Update buttons
                    tabButtons.forEach(btn => {
                        btn.classList.remove('active', 'border-blue-500', 'text-blue-600', 'bg-blue-50');
                        btn.classList.add('border-transparent', 'text-gray-500');
                    });
                    this.classList.add('active', 'border-blue-500', 'text-blue-600', 'bg-blue-50');
                    this.classList.remove('border-transparent', 'text-gray-500');
                    
                    // Update contents
                    tabContents.forEach(content => {
                        content.classList.add('hidden');
                        content.classList.remove('active');
                    });
                    document.getElementById(`${tabId}-tab`).classList.remove('hidden');
                    document.getElementById(`${tabId}-tab`).classList.add('active');
                });
            });

            // Smooth animations for progress bars
            const observerOptions = {
                threshold: 0.5,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.transition = 'width 1.5s ease-out';
                        entry.target.style.width = entry.target.getAttribute('data-width') + '%';
                    }
                });
            }, observerOptions);

            // Observe progress bars
            document.querySelectorAll('.bg-red-500, .bg-blue-500').forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                bar.setAttribute('data-width', parseFloat(width));
                observer.observe(bar);
            });

            // Range slider styling
            const rangeSlider = document.getElementById('jumlahCluster');
            if (rangeSlider) {
                rangeSlider.addEventListener('input', function() {
                    const value = (this.value - this.min) / (this.max - this.min) * 100;
                    this.style.background = `linear-gradient(to right, #3b82f6 0%, #3b82f6 ${value}%, #e5e7eb ${value}%, #e5e7eb 100%)`;
                });
                
                // Initialize slider background
                const initialValue = (rangeSlider.value - rangeSlider.min) / (rangeSlider.max - rangeSlider.min) * 100;
                rangeSlider.style.background = `linear-gradient(to right, #3b82f6 0%, #3b82f6 ${initialValue}%, #e5e7eb ${initialValue}%, #e5e7eb 100%)`;
            }
        });

        // LiveWire hook untuk animasi setelah update
        document.addEventListener('livewire:load', function() {
            Livewire.hook('message.processed', (message, component) => {
                // Re-initialize animations after LiveWire update
                const progressBars = document.querySelectorAll('.bg-red-500, .bg-blue-500');
                progressBars.forEach(bar => {
                    bar.style.transition = 'none';
                    bar.style.width = '0%';
                    setTimeout(() => {
                        bar.style.transition = 'width 1.5s ease-out';
                        bar.style.width = bar.getAttribute('data-width') + '%';
                    }, 100);
                });
            });
        });
    </script>

    <style>
        .slider {
            background: linear-gradient(to right, #3b82f6 0%, #3b82f6 50%, #e5e7eb 50%, #e5e7eb 100%);
        }
        
        .slider::-webkit-slider-thumb {
            appearance: none;
            height: 20px;
            width: 20px;
            border-radius: 50%;
            background: #3b82f6;
            cursor: pointer;
            border: 2px solid #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .slider::-moz-range-thumb {
            height: 20px;
            width: 20px;
            border-radius: 50%;
            background: #3b82f6;
            cursor: pointer;
            border: 2px solid #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .tab-content {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .hover-lift:hover {
            transform: translateY(-2px);
            transition: transform 0.2s ease-in-out;
        }
    </style>
</x-filament::page>