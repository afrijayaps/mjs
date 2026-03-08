<?php

namespace App\Filament\Resources\Contracts\Tables;

use App\Enums\ContractStatus;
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

class ContractsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('contract_number')
                    ->label('Nomor Kontrak Turunan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contractUmbrella.umbrella_number')
                    ->label('Kontrak Payung')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contract_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                TextColumn::make('plasma_name_snapshot')
                    ->label('Plasma')
                    ->searchable(),
                TextColumn::make('farm_name_snapshot')
                    ->label('Farm')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof ContractStatus ? ucfirst($state->value) : ucfirst((string) $state))
                    ->sortable(),
                TextColumn::make('check_ins_count')
                    ->label('Jumlah Check-In')
                    ->counts('checkIns')
                    ->sortable(),
                TextColumn::make('harvests_count')
                    ->label('Jumlah Panen')
                    ->counts('harvests')
                    ->sortable(),
                TextColumn::make('harvests_sum_total_weight_kg')
                    ->label('Total Kg Panen')
                    ->sum('harvests', 'total_weight_kg')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('harvests_sum_net_amount')
                    ->label('Total Net Panen')
                    ->sum('harvests', 'net_amount')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('settlement.payment_status')
                    ->label('Status Settlement')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof PaymentStatus
                        ? ucfirst($state->value)
                        : (filled($state) ? ucfirst((string) $state) : '-'))
                    ->sortable(),
                TextColumn::make('settlement.payable_to_plasma')
                    ->label('Payable Plasma')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'active' => 'Active',
                        'closed' => 'Closed',
                        'canceled' => 'Canceled',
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
