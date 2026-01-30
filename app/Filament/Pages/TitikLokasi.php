<?php
namespace App\Filament\Pages;

use App\Models\Barang;
use Filament\Pages\Page;

class TitikLokasi extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static string $view = 'filament.pages.titik-lokasi';
    protected static ?string $title = 'Titik Lokasi Barang';

    public function getViewData(): array
    {
        return [
            'records' => Barang::whereNotNull('latitude')->whereNotNull('longitude')->get(),
        ];
    }
}
