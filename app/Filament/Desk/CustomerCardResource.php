<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CustomerCardResource\Pages;
use App\Models\CustomerCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerCardResource extends Resource
{
    protected static ?string $model = CustomerCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Customers';

    protected static ?string $modelLabel = 'Customer Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Name')->required()->maxLength(180),
                Forms\Components\Select::make('pays_by')->label('Pays by')->options(['cash' => 'Cash', 'card' => 'Card', 'transfer' => 'Transfer'])->required(),
                Forms\Components\TextInput::make('promise')->label('Promise still open')->required()->maxLength(180),
                Forms\Components\DatePicker::make('since')->label('Customer since'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('pays_by')->label('Pays by')->badge()->searchable(),
                Tables\Columns\TextColumn::make('promise')->label('Promise still open')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('since')->label('Customer since')->date()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
