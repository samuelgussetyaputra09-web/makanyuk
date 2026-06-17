<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
public static function configure(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('id')
                ->label('ID Order')
                ->sortable()
                ->searchable(),

            TextColumn::make('user.name')
    ->label('Pelanggan')
    ->searchable()
    ->sortable(),

TextColumn::make('order_details_count')
    ->counts('orderDetails')
    ->label('Jumlah Item'),

TextColumn::make('tanggal_order')
    ->label('Tanggal Order')
    ->dateTime('d M Y H:i')
    ->sortable(),

            TextColumn::make('total_harga')
                ->label('Total Bayar')
                ->money('IDR')
                ->sortable(),

            TextColumn::make('status')
                ->badge()
                ->colors([
                    'warning' => 'pending',
                    'info' => 'diproses',
                    'success' => 'selesai',
                    'danger' => 'dibatalkan',
                ]),

            TextColumn::make('created_at')
                ->label('Dibuat')
                ->dateTime('d M Y H:i')
                ->toggleable(isToggledHiddenByDefault: true),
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