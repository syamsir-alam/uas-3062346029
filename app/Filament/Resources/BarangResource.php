<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BarangResource\Pages;
use App\Models\Barang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;

class BarangResource extends Resource
{
    protected static ?string $model = Barang::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Input Kode Barang
                TextInput::make('kode_barang')
                    ->required()
                    ->label('Kode Barang')
                    ->placeholder('Contoh: BRG-001'),

                // Input Nama Barang
                TextInput::make('nama_barang')
                    ->required()
                    ->label('Nama Barang'),

                // Input Harga Beli
                TextInput::make('harga_beli')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Harga Beli'),

                // Input Harga Jual
                TextInput::make('harga_jual')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Harga Jual'),

                // Input Kategori (Bagian dilingkari merah dibuat dropdown)
                Select::make('kategori')
                    ->options([
                        'Elektronik' => 'Elektronik',
                        'Fashion' => 'Fashion',
                        'Makanan' => 'Makanan',
                        'Pecah Belah' => 'Pecah Belah',
                    ])
                    ->required()
                    ->label('Kategori'),

                // Input Stok
                TextInput::make('stok')
                    ->required()
                    ->numeric()
                    ->label('Stok Barang'),

                // Input Latitude
                TextInput::make('latitude')
                    ->numeric()
                    ->label('Latitude')
                    ->placeholder('Contoh: -3.316694'),

                // Input Longitude
                TextInput::make('longitude')
                    ->numeric()
                    ->label('Longitude')
                    ->placeholder('Contoh: 114.590858'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_barang')->sortable()->searchable(),
                TextColumn::make('nama_barang')->searchable(),
                TextColumn::make('kategori')->sortable(),
                TextColumn::make('harga_jual')
                    ->money('IDR')
                    ->label('Harga Jual'),
                TextColumn::make('stok'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBarangs::route('/'),
            'create' => Pages\CreateBarang::route('/create'),
            'edit' => Pages\EditBarang::route('/{record}/edit'),
        ];
    }
}
