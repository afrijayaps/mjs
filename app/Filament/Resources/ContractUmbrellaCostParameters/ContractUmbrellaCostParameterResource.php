<?php

namespace App\Filament\Resources\ContractUmbrellaCostParameters;

use App\Filament\Resources\ContractUmbrellaCostParameters\Pages\CreateContractUmbrellaCostParameter;
use App\Filament\Resources\ContractUmbrellaCostParameters\Pages\EditContractUmbrellaCostParameter;
use App\Filament\Resources\ContractUmbrellaCostParameters\Pages\ListContractUmbrellaCostParameters;
use App\Filament\Resources\ContractUmbrellaCostParameters\Pages\ViewContractUmbrellaCostParameter;
use App\Filament\Resources\ContractUmbrellaCostParameters\Schemas\ContractUmbrellaCostParameterForm;
use App\Filament\Resources\ContractUmbrellaCostParameters\Schemas\ContractUmbrellaCostParameterInfolist;
use App\Filament\Resources\ContractUmbrellaCostParameters\Tables\ContractUmbrellaCostParametersTable;
use App\Models\ContractUmbrellaCostParameter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContractUmbrellaCostParameterResource extends Resource
{
    protected static ?string $model = ContractUmbrellaCostParameter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 15;

    protected static ?string $modelLabel = 'Parameter Biaya Kontrak Payung';

    protected static ?string $pluralModelLabel = 'Parameter Biaya Kontrak Payung';

    public static function form(Schema $schema): Schema
    {
        return ContractUmbrellaCostParameterForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ContractUmbrellaCostParameterInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContractUmbrellaCostParametersTable::configure($table);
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
            'index' => ListContractUmbrellaCostParameters::route('/'),
            'create' => CreateContractUmbrellaCostParameter::route('/create'),
            'view' => ViewContractUmbrellaCostParameter::route('/{record}'),
            'edit' => EditContractUmbrellaCostParameter::route('/{record}/edit'),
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
