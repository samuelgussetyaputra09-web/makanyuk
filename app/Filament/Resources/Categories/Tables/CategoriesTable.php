<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
    ->sortable(),

TextColumn::make('nama_kategori')
    ->searchable()
    ->sortable(),

TextColumn::make('created_at')
    ->dateTime()
    ->sortable(),

TextColumn::make('products_count')
    ->counts('products')
    ->label('Jumlah Menu')
    ->badge(),
            ])
            ->filters([
                //
            ])
           

    ->recordActions([

    \Filament\Actions\Action::make('lihat_menu')
        ->label('Lihat Menu')
        ->icon('heroicon-o-eye')
        ->url(fn ($record) =>
            route('filament.admin.resources.products.index', [
                'category_id' => $record->id,
            ])
        ),

    EditAction::make(),

])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
