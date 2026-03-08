<?php

namespace App\Filament\Resources\Sapronas;

use App\Filament\Resources\Sapronas\Pages\CreateSaprona;
use App\Filament\Resources\Sapronas\Pages\EditSaprona;
use App\Filament\Resources\Sapronas\Pages\ListSapronas;
use App\Filament\Resources\Sapronas\Pages\ViewSaprona;
use App\Filament\Resources\Sapronas\Schemas\SapronaForm;
use App\Filament\Resources\Sapronas\Schemas\SapronaInfolist;
use App\Filament\Resources\Sapronas\Tables\SapronasTable;
use App\Models\Saprona;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SapronaResource extends Resource
{
    protected static ?string $model = Saprona::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 60;

    protected static ?string $modelLabel = 'Saprona';

    protected static ?string $pluralModelLabel = 'Saprona';

    public static function form(Schema $schema): Schema
    {
        return SapronaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SapronaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SapronasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSapronas::route('/'),
            'create' => CreateSaprona::route('/create'),
            'view' => ViewSaprona::route('/{record}'),
            'edit' => EditSaprona::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
