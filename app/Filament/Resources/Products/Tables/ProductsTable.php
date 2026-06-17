<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('gambar')
                    ->label('Foto')
                    ->circular()
                    ->size(60),

                TextColumn::make('nama_produk')
                    ->label(' Menu')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('category.nama_kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color('warning'),

                TextColumn::make('harga')
                    ->label('Harga')
                    ->money('IDR')
                    ->badge()
                    ->color('success')
                    ->sortable(),

                TextColumn::make('stok')
                    ->label('Stok')
                    ->badge()
                    ->color(fn ($state) => $state > 10 ? 'success' : 'danger')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])

            ->filters([

                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'nama_kategori')
                    ->default(request()->get('category_id')),

            ])

            ->recordActions([

                Action::make('pesan')
                    ->label('🛒 Pesan')
                    ->icon('heroicon-o-shopping-cart')
                    ->button()
                    ->color('success')
                    ->url(fn ($record) => route(
                        'filament.admin.resources.orders.create',
                        [
                            'product_id' => $record->id,
                        ]
                    )),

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