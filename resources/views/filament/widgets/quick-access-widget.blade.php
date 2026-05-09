<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                {{-- Ikon 'petir' untuk akses cepat --}}
                <svg class="w-5 h-5 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                </svg>
                <span class="text-lg font-semibold">Akses Cepat</span>
            </div>
        </x-slot>

        {{-- 
            Grid diubah menjadi 2 kolom di layar sedang dan 4 kolom di layar besar
            agar seimbang untuk 4 item.
        --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
            {{-- Card 1: Tambah Data Malaria --}}
            <a href="{{ \App\Filament\Resources\MalariaResource::getUrl('index') }}"
               class="flex flex-col p-4 space-y-2 text-left bg-white border border-gray-300 rounded-lg shadow-sm transition-all duration-150 hover:shadow-md hover:border-primary-500 dark:bg-gray-800 dark:border-gray-700 dark:hover:border-primary-400">
                
                <div class="flex-shrink-0">
                    <x-heroicon-s-document-duplicate class="w-8 h-8 text-primary-600 dark:text-primary-400"/>
                </div>
                
                <div>
                    <span class="text-base font-semibold text-gray-900 dark:text-white">Data Malaria</span>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Kelola dan pantau data kasus malaria secara efisien..</p>
                </div>
            </a>
            {{-- Card 2: Tambah Data DBD --}}
            {{-- 
                PERHATIKAN: Di kode Anda sebelumnya, link ini tertukar dengan Malaria.
                Sekarang sudah diperbaiki: DBDResource mengarah ke "Data DBD".
            --}}
            <a href="{{ \App\Filament\Resources\DBDResource::getUrl('index') }}"
               class="flex flex-col p-4 space-y-2 text-left bg-white border border-gray-300 rounded-lg shadow-sm transition-all duration-150 hover:shadow-md hover:border-primary-500 dark:bg-gray-800 dark:border-gray-700 dark:hover:border-primary-400">
                
                <div class="flex-shrink-0">
                    {{-- Menggunakan ikon 'outline' (o) dan ukuran lebih besar (w-8 h-8) --}}
                    <x-heroicon-s-clipboard-document-list class="w-8 h-8 text-primary-600 dark:text-primary-400"/>
                </div>
                
                <div>
                    <span class="text-base font-semibold text-gray-900 dark:text-white">Data DBD</span>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Kelola data kasus DBD dengan cepat dan terstruktur.</p>
                </div>
            </a>

            

            {{-- Card 3: Visualisasi Data --}}
            <a href="{{ \App\Filament\Pages\Visualisasi::getUrl() }}"
               class="flex flex-col p-4 space-y-2 text-left bg-white border border-gray-300 rounded-lg shadow-sm transition-all duration-150 hover:shadow-md hover:border-primary-500 dark:bg-gray-800 dark:border-gray-700 dark:hover:border-primary-400">
                
                <div class="flex-shrink-0">
                    <x-heroicon-s-chart-pie class="w-8 h-8 text-primary-600 dark:text-primary-400"/>
                </div>
                
                <div>
                    <span class="text-base font-semibold text-gray-900 dark:text-white">Visualisasi Data</span>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tampilkan grafik dan tren untuk analisis penyakit.</p>
                </div>
            </a>

            {{-- Card 4: Metode Clustering --}}
            {{-- Tombol ini sekarang konsisten dengan yang lain --}}
            <a href="{{ \App\Filament\Pages\Clustering::getUrl() }}"
               class="flex flex-col p-4 space-y-2 text-left bg-white border border-gray-300 rounded-lg shadow-sm transition-all duration-150 hover:shadow-md hover:border-primary-500 dark:bg-gray-800 dark:border-gray-700 dark:hover:border-primary-400">
                
                <div class="flex-shrink-0">
                    <x-heroicon-s-cube-transparent class="w-8 h-8 text-primary-600 dark:text-primary-400"/>
                </div>
                
                <div>
                    <span class="text-base font-semibold text-gray-900 dark:text-white">Metode Clustering</span>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Kelompokkan data untuk mengidentifikasi pola dan wilayah rawan.</p>
                </div>
            </a>

        </div>
    </x-filament::section>
</x-filament-widgets::widget>