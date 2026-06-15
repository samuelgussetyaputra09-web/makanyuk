<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('nama_kategori')
                    ->label('Kategori')
                    ->size('Large'),

                RepeatableEntry::make('products')
                    ->label('Daftar Menu')
                    ->schema([

                        ImageEntry::make('gambar')
                            ->label('')
                            ->height(180),

                        TextEntry::make('nama_produk')
                            ->label('Nama Menu')
                            ->weight('Bold'),

                        TextEntry::make('harga')
                            ->label('Harga')
                            ->money('IDR'),

                        TextEntry::make('stok')
                            ->label('Stok Tersedia'),

                        TextEntry::make('deskripsi')
                            ->label('Deskripsi')
                            ->placeholder('Tidak ada deskripsi'),

                    ])
                    ->columns(1),

                TextEntry::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i'),

                TextEntry::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i'),

            ]);
    }
}