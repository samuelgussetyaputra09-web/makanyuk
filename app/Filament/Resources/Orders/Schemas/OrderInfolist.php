<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('id')
                    ->label('ID Order'),

                TextEntry::make('user.name')
                    ->label('Pelanggan'),

                TextEntry::make('tanggal_order')
                    ->label('Tanggal Order')
                    ->dateTime(),

                TextEntry::make('total_harga')
                    ->label('Total Bayar')
                    ->money('IDR'),

                TextEntry::make('status')
                    ->badge(),

                RepeatableEntry::make('orderDetails')
                    ->label('Daftar Pesanan')
                    ->schema([

                        TextEntry::make('product.nama_produk')
                            ->label('Produk'),

                        TextEntry::make('qty')
                            ->label('Jumlah'),

                        TextEntry::make('harga_satuan')
                            ->label('Harga')
                            ->money('IDR'),

                        TextEntry::make('subtotal')
                            ->label('Subtotal')
                            ->money('IDR'),

                        TextEntry::make('catatan')
                            ->label('Catatan')
                            ->placeholder('-'),

                    ]),

            ]);
    }
}