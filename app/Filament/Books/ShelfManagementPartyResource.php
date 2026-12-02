<?php

namespace App\Filament\Books;

use App\Filament\Books\ShelfManagementPartyResource\Pages;
use App\Models\ShelfManagementParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ShelfManagementPartyResource extends Resource
{
    protected static ?string $model = ShelfManagementParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Shelf Management';

    protected static ?string $modelLabel = 'Accounts · Shelf Management';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('shopper_name')->label('Shopper')->required()->maxLength(180),
                Forms\Components\TextInput::make('loyalty_code')->label('Loyalty code')->required()->maxLength(180),
                Forms\Components\TextInput::make('visit_count')->label('Visits')->numeric(),
                Forms\Components\TextInput::make('preferred_aisle')->label('Preferred aisle')->required()->maxLength(180),
                Forms\Components\Textarea::make('shopper_note')->label('Shopper note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('contact_name')->label('Contact')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('shopper_name')->label('Shopper')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('loyalty_code')->label('Loyalty code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visit_count')->label('Visits')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('preferred_aisle')->label('Preferred aisle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shopper_note')->label('Shopper note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('contact_name')->label('Contact')->searchable()->sortable(),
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
