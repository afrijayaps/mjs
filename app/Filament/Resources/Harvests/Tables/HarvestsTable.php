<?php

namespace App\Filament\Resources\Harvests\Tables;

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
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HarvestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('harvest_date')
                    ->label('Tanggal Panen')
                    ->date()
                    ->sortable(),
                TextColumn::make('contract.contract_number')
                    ->label('Kontrak Turunan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('bakul.name')
                    ->label('Bakul')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('plasma.name')
                    ->label('Plasma')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('quantity_ekor')
                    ->label('Ekor')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total_weight_kg')
                    ->label('Total Kg')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('avg_weight_kg')
                    ->label('Avg Kg/Ekor')
                    ->numeric(decimalPlaces: 4)
                    ->sortable(),
                TextColumn::make('price_per_kg')
                    ->label('Harga / Kg')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('net_amount')
                    ->label('Net')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('payment_status')
                    ->label('Status Bayar')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof PaymentStatus ? ucfirst($state->value) : ucfirst((string) $state))
                    ->sortable(),
                TextColumn::make('paid_at')
                    ->label('Paid At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Status Bayar')
                    ->options(PaymentStatus::options()),
                Filter::make('harvest_date_range')
                    ->label('Rentang Tanggal Panen')
                    ->schema([
                        DatePicker::make('from')->label('Dari'),
                        DatePicker::make('until')->label('Sampai'),
                    ])
                    ->query(static function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, static fn (Builder $subQuery, $from): Builder => $subQuery->whereDate('harvest_date', '>=', $from))
                            ->when($data['until'] ?? null, static fn (Builder $subQuery, $until): Builder => $subQuery->whereDate('harvest_date', '<=', $until));
                    }),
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
