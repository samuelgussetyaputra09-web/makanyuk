<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\Order;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('order_id')
    ->relationship('order', 'id')
    ->live()
    ->afterStateUpdated(function ($state, callable $set) {

        $order = \App\Models\Order::find($state);

        if ($order) {
            $set('jumlah_bayar', $order->total_harga);
            $set('tanggal_bayar', $order->tanggal_order);
        }

    })
    ->required(),
               Select::make('metode_pembayaran')
    ->options([
        'cash' => 'Cash',
        'transfer' => 'Transfer',
        'qris' => 'QRIS',
    ])
    ->required(),
               TextInput::make('jumlah_bayar')
    ->numeric()
    ->readOnly()
    ->required(),
                DateTimePicker::make('tanggal_bayar')
    ->displayFormat('d F Y, H:i')
    ->default(now())
    ->disabled()
    ->dehydrated()
    ->required(),
                Select::make('status_pembayaran')
    ->options([
        'belum_bayar' => 'Belum Bayar',
        'lunas' => 'Lunas',
        'gagal' => 'Gagal',
    ])
    ->default('belum_bayar')
    ->required(),   
            ]);
    }
}
