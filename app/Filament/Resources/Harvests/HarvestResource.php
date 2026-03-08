<?php

namespace App\Filament\Resources\Harvests;

use App\Filament\Resources\Harvests\Pages\CreateHarvest;
use App\Filament\Resources\Harvests\Pages\EditHarvest;
use App\Filament\Resources\Harvests\Pages\ListHarvests;
use App\Filament\Resources\Harvests\Pages\ViewHarvest;
use App\Filament\Resources\Harvests\Schemas\HarvestForm;
use App\Filament\Resources\Harvests\Schemas\HarvestInfolist;
use App\Filament\Resources\Harvests\Tables\HarvestsTable;
use App\Models\Harvest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HarvestResource extends Resource
{
    protected static ?string $model = Harvest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 60;

    protected static ?string $modelLabel = 'Panen Livebird';

    protected static ?string $pluralModelLabel = 'Panen Livebird';

    public static function form(Schema $schema): Schema
    {
        return HarvestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return HarvestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HarvestsTable::configure($table);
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
            'index' => ListHarvests::route('/'),
            'create' => CreateHarvest::route('/create'),
            'view' => ViewHarvest::route('/{record}'),
            'edit' => EditHarvest::route('/{record}/edit'),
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
