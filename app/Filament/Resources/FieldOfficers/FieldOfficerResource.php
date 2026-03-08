<?php

namespace App\Filament\Resources\FieldOfficers;

use App\Filament\Resources\FieldOfficers\Pages\CreateFieldOfficer;
use App\Filament\Resources\FieldOfficers\Pages\EditFieldOfficer;
use App\Filament\Resources\FieldOfficers\Pages\ListFieldOfficers;
use App\Filament\Resources\FieldOfficers\Pages\ViewFieldOfficer;
use App\Filament\Resources\FieldOfficers\Schemas\FieldOfficerForm;
use App\Filament\Resources\FieldOfficers\Schemas\FieldOfficerInfolist;
use App\Filament\Resources\FieldOfficers\Tables\FieldOfficersTable;
use App\Models\FieldOfficer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FieldOfficerResource extends Resource
{
    protected static ?string $model = FieldOfficer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 40;

    protected static ?string $modelLabel = 'Petugas Lapangan';

    protected static ?string $pluralModelLabel = 'Petugas Lapangan';

    public static function form(Schema $schema): Schema
    {
        return FieldOfficerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FieldOfficerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FieldOfficersTable::configure($table);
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
            'index' => ListFieldOfficers::route('/'),
            'create' => CreateFieldOfficer::route('/create'),
            'view' => ViewFieldOfficer::route('/{record}'),
            'edit' => EditFieldOfficer::route('/{record}/edit'),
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
