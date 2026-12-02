<?php

namespace App\Filament\Books;

use App\Filament\Books\IngredientTrackerRecordResource\Pages;
use App\Models\IngredientTrackerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class IngredientTrackerRecordResource extends Resource
{
    protected static ?string $model = IngredientTrackerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Ingredient Tracker';

    protected static ?string $modelLabel = 'Ingredient Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('ticket_no')->label('Ticket')->required()->maxLength(180),
                Forms\Components\TextInput::make('table_code')->label('Table')->required()->maxLength(180),
                Forms\Components\TextInput::make('cover_count')->label('Covers')->numeric(),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
                Forms\Components\TextInput::make('balance_due')->label('Balance')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_no')->label('Ticket')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('table_code')->label('Table')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cover_count')->label('Covers')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('balance_due')->label('Balance')->searchable()->sortable(),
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
