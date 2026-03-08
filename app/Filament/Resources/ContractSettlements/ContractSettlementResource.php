<?php

namespace App\Filament\Resources\ContractSettlements;

use App\Filament\Resources\ContractSettlements\Pages\CreateContractSettlement;
use App\Filament\Resources\ContractSettlements\Pages\EditContractSettlement;
use App\Filament\Resources\ContractSettlements\Pages\ListContractSettlements;
use App\Filament\Resources\ContractSettlements\Pages\ViewContractSettlement;
use App\Filament\Resources\ContractSettlements\Schemas\ContractSettlementForm;
use App\Filament\Resources\ContractSettlements\Schemas\ContractSettlementInfolist;
use App\Filament\Resources\ContractSettlements\Tables\ContractSettlementsTable;
use App\Models\ContractSettlement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContractSettlementResource extends Resource
{
    protected static ?string $model = ContractSettlement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 70;

    protected static ?string $modelLabel = 'Settlement Plasma';

    protected static ?string $pluralModelLabel = 'Settlement Plasma';

    public static function form(Schema $schema): Schema
    {
        return ContractSettlementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ContractSettlementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContractSettlementsTable::configure($table);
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
            'index' => ListContractSettlements::route('/'),
            'create' => CreateContractSettlement::route('/create'),
            'view' => ViewContractSettlement::route('/{record}'),
            'edit' => EditContractSettlement::route('/{record}/edit'),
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
