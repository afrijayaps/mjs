<?php

namespace App\Filament\Resources\Plasmas;

use App\Filament\Resources\Plasmas\Pages\CreatePlasma;
use App\Filament\Resources\Plasmas\Pages\EditPlasma;
use App\Filament\Resources\Plasmas\Pages\ListPlasmas;
use App\Filament\Resources\Plasmas\Pages\ViewPlasma;
use App\Filament\Resources\Plasmas\Schemas\PlasmaForm;
use App\Filament\Resources\Plasmas\Schemas\PlasmaInfolist;
use App\Filament\Resources\Plasmas\Tables\PlasmasTable;
use App\Models\Plasma;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PlasmaResource extends Resource
{
    protected static ?string $model = Plasma::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 10;

    protected static ?string $modelLabel = 'Plasma';

    protected static ?string $pluralModelLabel = 'Plasma';

    public static function form(Schema $schema): Schema
    {
        return PlasmaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PlasmaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PlasmasTable::configure($table);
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
            'index' => ListPlasmas::route('/'),
            'create' => CreatePlasma::route('/create'),
            'view' => ViewPlasma::route('/{record}'),
            'edit' => EditPlasma::route('/{record}/edit'),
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
