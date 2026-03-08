<?php

namespace App\Filament\Resources\Bakuls;

use App\Filament\Resources\Bakuls\Pages\CreateBakul;
use App\Filament\Resources\Bakuls\Pages\EditBakul;
use App\Filament\Resources\Bakuls\Pages\ListBakuls;
use App\Filament\Resources\Bakuls\Pages\ViewBakul;
use App\Filament\Resources\Bakuls\Schemas\BakulForm;
use App\Filament\Resources\Bakuls\Schemas\BakulInfolist;
use App\Filament\Resources\Bakuls\Tables\BakulsTable;
use App\Models\Bakul;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BakulResource extends Resource
{
    protected static ?string $model = Bakul::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 50;

    protected static ?string $modelLabel = 'Bakul';

    protected static ?string $pluralModelLabel = 'Bakul';

    public static function form(Schema $schema): Schema
    {
        return BakulForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BakulInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BakulsTable::configure($table);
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
            'index' => ListBakuls::route('/'),
            'create' => CreateBakul::route('/create'),
            'view' => ViewBakul::route('/{record}'),
            'edit' => EditBakul::route('/{record}/edit'),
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
