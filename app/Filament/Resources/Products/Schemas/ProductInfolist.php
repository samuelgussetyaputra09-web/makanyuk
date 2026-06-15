<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama_produk'),

                TextEntry::make('harga'),

                TextEntry::make('stok'),

                TextEntry::make('deskripsi'),

                ImageEntry::make('gambar'),

                TextEntry::make('category.nama_kategori')
                    ->label('Kategori'),
            ]);
    }
}