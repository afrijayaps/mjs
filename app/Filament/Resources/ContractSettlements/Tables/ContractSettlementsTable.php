<?php

namespace App\Filament\Resources\ContractSettlements\Tables;

use App\Enums\PaymentStatus;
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

class ContractSettlementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('settlement_date')
                    ->label('Tanggal Settlement')
                    ->date()
                    ->sortable(),
                TextColumn::make('contract.contract_number')
                    ->label('Kontrak Turunan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contract.plasma_name_snapshot')
                    ->label('Plasma')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('total_harvest_kg')
                    ->label('Total Harvest (Kg)')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('total_net_revenue')
                    ->label('Total Net')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('payable_to_plasma')
                    ->label('Payable')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('plasma_debt_amount')
                    ->label('Piutang')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('payment_status')
                    ->label('Status Bayar')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof PaymentStatus ? ucfirst($state->value) : ucfirst((string) $state))
                    ->sortable(),
                TextColumn::make('paid_amount')
                    ->label('Nominal Dibayar')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Status Bayar')
                    ->options(PaymentStatus::options()),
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
