<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
           ->columns([
    TextColumn::make('id')
        ->sortable(),

    TextColumn::make('nama_produk')
        ->searchable()
        ->sortable(),

    TextColumn::make('category.nama_kategori')
        ->label('Kategori'),

    TextColumn::make('harga')
        ->sortable(),

    TextColumn::make('stok')
        ->sortable(),

    TextColumn::make('created_at')
        ->dateTime()
        ->sortable(),
        ])
    
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
