<?php

namespace App\Filament\Resources\ContractCostParameters;

use App\Filament\Resources\ContractCostParameters\Pages\CreateContractCostParameter;
use App\Filament\Resources\ContractCostParameters\Pages\EditContractCostParameter;
use App\Filament\Resources\ContractCostParameters\Pages\ListContractCostParameters;
use App\Filament\Resources\ContractCostParameters\Pages\ViewContractCostParameter;
use App\Filament\Resources\ContractCostParameters\Schemas\ContractCostParameterForm;
use App\Filament\Resources\ContractCostParameters\Schemas\ContractCostParameterInfolist;
use App\Filament\Resources\ContractCostParameters\Tables\ContractCostParametersTable;
use App\Models\ContractCostParameter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContractCostParameterResource extends Resource
{
    protected static ?string $model = ContractCostParameter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 30;

    protected static ?string $modelLabel = 'Parameter Biaya Kontrak';

    protected static ?string $pluralModelLabel = 'Parameter Biaya Kontrak';

    public static function form(Schema $schema): Schema
    {
        return ContractCostParameterForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ContractCostParameterInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContractCostParametersTable::configure($table);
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
            'index' => ListContractCostParameters::route('/'),
            'create' => CreateContractCostParameter::route('/create'),
            'view' => ViewContractCostParameter::route('/{record}'),
            'edit' => EditContractCostParameter::route('/{record}/edit'),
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
