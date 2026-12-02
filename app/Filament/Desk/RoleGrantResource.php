<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RoleGrantResource\Pages;
use App\Models\RoleGrant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RoleGrantResource extends Resource
{
    protected static ?string $model = RoleGrant::class;

    protected static ?string $navigationIcon = 'heroicon-o-key';

    protected static ?string $navigationLabel = 'Roles';

    protected static ?string $modelLabel = 'User Roles Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('person')->label('Person')->required()->maxLength(180),
                Forms\Components\TextInput::make('role')->label('Role')->required()->maxLength(180),
                Forms\Components\TextInput::make('granted_by')->label('Granted by')->required()->maxLength(180),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('person')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role')->label('Role')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('granted_by')->label('Granted by')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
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
