<x-filament-panels::page>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map { height: 500px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
    </style>

    <x-filament::section>
        <div id="map" wire:ignore></div>
    </x-filament::section>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Titik tengah peta (Contoh: Banjarmasin)
            var map = L.map('map').setView([-3.316694, 114.590111], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Perulangan untuk memunculkan marker dari database
            @foreach($this->getViewData()['records'] as $barang)
                L.marker([{{ $barang->latitude }}, {{ $barang->longitude }}])
                    .addTo(map)
                    .bindPopup("<b>{{ $barang->nama_barang }}</b><br>Kategori: {{ $barang->kategori }}<br>Stok: {{ $barang->stok }}");
            @endforeach
        });
    </script>
</x-filament-panels::page>
