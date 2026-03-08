<?php

namespace App\Filament\Resources\SapronaDistributions;

use App\Filament\Resources\SapronaDistributions\Pages\CreateSapronaDistribution;
use App\Filament\Resources\SapronaDistributions\Pages\EditSapronaDistribution;
use App\Filament\Resources\SapronaDistributions\Pages\ListSapronaDistributions;
use App\Filament\Resources\SapronaDistributions\Pages\ViewSapronaDistribution;
use App\Filament\Resources\SapronaDistributions\Schemas\SapronaDistributionForm;
use App\Filament\Resources\SapronaDistributions\Schemas\SapronaDistributionInfolist;
use App\Filament\Resources\SapronaDistributions\Tables\SapronaDistributionsTable;
use App\Models\SapronaDistribution;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SapronaDistributionResource extends Resource
{
    protected static ?string $model = SapronaDistribution::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 50;

    protected static ?string $modelLabel = 'Distribusi Saprona';

    protected static ?string $pluralModelLabel = 'Distribusi Saprona';

    public static function form(Schema $schema): Schema
    {
        return SapronaDistributionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SapronaDistributionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SapronaDistributionsTable::configure($table);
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
            'index' => ListSapronaDistributions::route('/'),
            'create' => CreateSapronaDistribution::route('/create'),
            'view' => ViewSapronaDistribution::route('/{record}'),
            'edit' => EditSapronaDistribution::route('/{record}/edit'),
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
