<?php

namespace App\Filament\Resources\OrderDetails\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;
use App\Models\Product;

class OrderDetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Forms\Components\Select::make('order_id')
                    ->relationship('order', 'id')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Order'),

               Forms\Components\Select::make('product_id')
    ->relationship('product', 'nama_produk')
    ->searchable()
    ->preload()
    ->required()
    ->live()
    ->afterStateUpdated(function ($state, callable $get, callable $set) {

        $product = Product::find($state);

        if ($product) {

            $set('harga_satuan', $product->harga);

            $qty = $get('qty') ?? 1;

            $set('subtotal', $product->harga * $qty);
        }
    })
    ->label('Produk'),

                Forms\Components\TextInput::make('qty')
                    ->numeric()
                    ->default(1)
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $get, callable $set) {

                        $harga = $get('harga_satuan') ?? 0;

                        $set('subtotal', $harga * $state);
                    })
                    ->label('Jumlah'),

                Forms\Components\TextInput::make('harga_satuan')
                    ->numeric()
                    ->readOnly()
                    ->required()
                    ->label('Harga Satuan'),

                Forms\Components\TextInput::make('subtotal')
                    ->numeric()
                    ->readOnly()
                    ->required()
                    ->label('Subtotal'),

                Forms\Components\Textarea::make('catatan')
                    ->placeholder('Pedas level 3, tanpa bawang, tambah telur')
                    ->rows(3)
                    ->columnSpanFull()
                    ->label('Catatan'),
            ]);
    }
}