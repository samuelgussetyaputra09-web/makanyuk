<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;
use App\Models\Product;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        $selectedProduct = null;

        if (request()->has('product_id')) {
            $selectedProduct = Product::find(request()->get('product_id'));
        }

        return $schema
            ->components([

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),

                Forms\Components\DateTimePicker::make('tanggal_order')
                    ->default(now())
                    ->disabled()
                    ->dehydrated()
                    ->required(),

                Forms\Components\Select::make('product_id')
                    ->label('Produk')
                    ->options(Product::pluck('nama_produk', 'id'))
                    ->default(request()->get('product_id'))
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {

                        $product = Product::find($state);

                        if ($product) {
                            $jumlah = $get('jumlah_pesanan') ?? 1;
                            $set('total_harga', $product->harga * $jumlah);
                        }
                    })
                    ->required(),

                Forms\Components\TextInput::make('jumlah_pesanan')
                    ->label('Jumlah Pesanan')
                    ->numeric()
                    ->default(1)
                    ->minValue(1)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {

                        $product = Product::find($get('product_id'));

                        if ($product) {
                            $set('total_harga', $product->harga * $state);
                        }
                    })
                    ->required(),

                Forms\Components\TextInput::make('total_harga')
                    ->label('Total Harga')
                    ->numeric()
                    ->readOnly()
                    ->default($selectedProduct?->harga ?? 0)
                    ->required(),

                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'diproses' => 'Diproses',
                        'siap_disajikan' => 'Siap Disajikan',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ])
                    ->default('pending')
                    ->required(),

            ]);
    }
}