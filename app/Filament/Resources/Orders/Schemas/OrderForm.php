<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),

                Forms\Components\DatePicker::make('tanggal_order')
                    ->required(),

                Forms\Components\TextInput::make('total_harga')
                    ->numeric()
                    ->required(),
            ]);
    }
}