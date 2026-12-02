<?php

namespace App\Filament\Desk;

use App\Filament\Desk\KpiMarkResource\Pages;
use App\Models\KpiMark;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KpiMarkResource extends Resource
{
    protected static ?string $model = KpiMark::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'KPIs';

    protected static ?string $modelLabel = 'KPI Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('kpi')->label('KPI')->required()->maxLength(180),
                Forms\Components\DatePicker::make('week_of')->label('Week'),
                Forms\Components\TextInput::make('target')->label('Target')->numeric(),
                Forms\Components\TextInput::make('actual')->label('Actual')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kpi')->label('KPI')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('week_of')->label('Week')->date()->sortable(),
                Tables\Columns\TextColumn::make('target')->label('Target')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('actual')->label('Actual')->searchable()->sortable(),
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
