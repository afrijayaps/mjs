<?php

namespace App\Filament\Resources\Cages;

use App\Filament\Resources\Cages\Pages\CreateCage;
use App\Filament\Resources\Cages\Pages\EditCage;
use App\Filament\Resources\Cages\Pages\ListCages;
use App\Filament\Resources\Cages\Pages\ViewCage;
use App\Filament\Resources\Cages\Schemas\CageForm;
use App\Filament\Resources\Cages\Schemas\CageInfolist;
use App\Filament\Resources\Cages\Tables\CagesTable;
use App\Models\Cage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CageResource extends Resource
{
    protected static ?string $model = Cage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 30;

    protected static ?string $modelLabel = 'Kandang';

    protected static ?string $pluralModelLabel = 'Kandang';

    public static function form(Schema $schema): Schema
    {
        return CageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CagesTable::configure($table);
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
            'index' => ListCages::route('/'),
            'create' => CreateCage::route('/create'),
            'view' => ViewCage::route('/{record}'),
            'edit' => EditCage::route('/{record}/edit'),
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
