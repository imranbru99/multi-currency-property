<?php

namespace App\Filament\Books;

use App\Filament\Books\MultiCurrencyPropertyRecordResource\Pages;
use App\Models\MultiCurrencyPropertyRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MultiCurrencyPropertyRecordResource extends Resource
{
    protected static ?string $model = MultiCurrencyPropertyRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Multi Currency Property';

    protected static ?string $modelLabel = 'Multi Currency Property';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('property_code')->label('Property code')->required()->maxLength(180),
                Forms\Components\TextInput::make('address_line')->label('Address')->required()->maxLength(180),
                Forms\Components\DatePicker::make('available_on')->label('Available'),
                Forms\Components\Textarea::make('property_note')->label('Property note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('asking_price')->label('Asking price')->numeric(),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('property_code')->label('Property code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('address_line')->label('Address')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('available_on')->label('Available')->date()->sortable(),
                Tables\Columns\TextColumn::make('property_note')->label('Property note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('asking_price')->label('Asking price')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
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
