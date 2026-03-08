<?php

namespace App\Filament\Resources\ContractCostParameters\Tables;

use App\Enums\SideType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ContractCostParametersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('contract.contract_number')
                    ->label('Kontrak Turunan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contract.contractUmbrella.umbrella_number')
                    ->label('Kontrak Payung')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('side_type')
                    ->label('Sisi')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof SideType ? ucfirst($state->value) : ucfirst((string) $state))
                    ->sortable(),
                TextColumn::make('hpp')
                    ->label('HPP')
                    ->numeric(decimalPlaces: 2),
                TextColumn::make('bep_total_per_kg')
                    ->label('BEP Total / Kg')
                    ->numeric(decimalPlaces: 2),
                TextColumn::make('updated_at')
                    ->label('Update')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('side_type')
                    ->label('Sisi')
                    ->options([
                        SideType::Inti->value => 'Inti',
                        SideType::Plasma->value => 'Plasma',
                    ]),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
