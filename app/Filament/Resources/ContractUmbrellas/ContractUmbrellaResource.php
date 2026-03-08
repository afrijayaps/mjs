<?php

namespace App\Filament\Resources\ContractUmbrellas;

use App\Filament\Resources\ContractUmbrellas\Pages\CreateContractUmbrella;
use App\Filament\Resources\ContractUmbrellas\Pages\EditContractUmbrella;
use App\Filament\Resources\ContractUmbrellas\Pages\ListContractUmbrellas;
use App\Filament\Resources\ContractUmbrellas\Pages\ViewContractUmbrella;
use App\Filament\Resources\ContractUmbrellas\Schemas\ContractUmbrellaForm;
use App\Filament\Resources\ContractUmbrellas\Schemas\ContractUmbrellaInfolist;
use App\Filament\Resources\ContractUmbrellas\Tables\ContractUmbrellasTable;
use App\Models\ContractUmbrella;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContractUmbrellaResource extends Resource
{
    protected static ?string $model = ContractUmbrella::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 10;

    protected static ?string $modelLabel = 'Kontrak Payung';

    protected static ?string $pluralModelLabel = 'Kontrak Payung';

    public static function form(Schema $schema): Schema
    {
        return ContractUmbrellaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ContractUmbrellaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContractUmbrellasTable::configure($table);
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
            'index' => ListContractUmbrellas::route('/'),
            'create' => CreateContractUmbrella::route('/create'),
            'view' => ViewContractUmbrella::route('/{record}'),
            'edit' => EditContractUmbrella::route('/{record}/edit'),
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
