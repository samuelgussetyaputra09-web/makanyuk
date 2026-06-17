<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;


class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
       return $schema
    ->components([
        Forms\Components\TextInput::make('nama_produk')
            ->required(),

        Forms\Components\TextInput::make('harga')
            ->numeric()
            ->required(),

        Forms\Components\TextInput::make('stok')
            ->numeric()
            ->required(),

        Forms\Components\Textarea::make('deskripsi'),

        Forms\Components\FileUpload::make('gambar')
    ->image()
    ->directory('products')
    ->required(),

        Forms\Components\Select::make('category_id')
            ->relationship('category', 'nama_kategori')
            ->required(),
    ]);
    }
}
