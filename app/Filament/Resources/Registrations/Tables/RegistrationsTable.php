<?php

namespace App\Filament\Resources\Registrations\Tables;

use App\Enums\PaymentMethod;
use App\Enums\RegistrationStatus;
use App\Exports\RegistrationsExport;
use App\Models\Registration;
use App\Services\RegistrationService;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('registration_id')
                    ->label('Registration ID')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('full_name')
                    ->label('Name')
                    ->formatStateUsing(fn (Registration $record): string => $record->displayName())
                    ->searchable(['title', 'full_name'])
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('paper_id')
                    ->label('Paper ID')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('passport_number')
                    ->label('Citizen ID / Passport')
                    ->searchable()
                    ->placeholder('-')
                    ->url(fn (Registration $record): ?string => $record->passportDocumentUrl())
                    ->openUrlInNewTab()
                    ->toggleable(),
                TextColumn::make('country')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('participant_type')
                    ->label('Type')
                    ->formatStateUsing(fn (Registration $record): string => $record->participantTypeLabel())
                    ->wrap(),
                TextColumn::make('category')
                    ->label('Period')
                    ->formatStateUsing(fn (Registration $record): string => $record->categoryLabel()),
                TextColumn::make('payment_method')
                    ->label('Payment')
                    ->badge(),
                TextColumn::make('total_amount_usd')
                    ->label('Total (USD)')
                    ->formatStateUsing(fn (Registration $record): string => number_format($record->payableUsd(), 2))
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('paid_at')
                    ->dateTime('d/m/Y H:i')
                    ->timezone('Asia/Ho_Chi_Minh')
                    ->placeholder('-')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('d/m/Y H:i')
                    ->timezone('Asia/Ho_Chi_Minh')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(RegistrationStatus::class),
                SelectFilter::make('payment_method')
                    ->label('Payment method')
                    ->options(PaymentMethod::class),
                SelectFilter::make('participant_type')
                    ->options(collect(config('registration.participant_types'))
                        ->mapWithKeys(fn (array $item, string $key): array => [$key => $item['label']])
                        ->all()),
                SelectFilter::make('category')
                    ->options(collect(config('registration.categories'))
                        ->mapWithKeys(fn (array $item, string $key): array => [$key => $item['label']])
                        ->all()),
            ])
            ->headerActions([
                Action::make('exportExcel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->action(function ($livewire): BinaryFileResponse {
                        $registrations = $livewire->getTableQueryForExport()->get();

                        return Excel::download(
                            new RegistrationsExport($registrations),
                            'icdsaia-2026-registrations-'.now()->format('Ymd-His').'.xlsx',
                        );
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('approvePayment')
                    ->label('Approve payment')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Registration $record): bool => $record->isPending())
                    ->form([
                        Toggle::make('send_email')
                            ->label('Send confirmation email')
                            ->helperText('Leave off if the registrant already received the registration email.')
                            ->default(fn (Registration $record): bool => blank($record->confirmation_email_sent_at)),
                    ])
                    ->requiresConfirmation()
                    ->modalHeading('Approve payment')
                    ->modalDescription(fn (Registration $record): string => "Mark {$record->registration_id} as paid?")
                    ->action(function (Registration $record, array $data, RegistrationService $registrations): void {
                        $registrations->markAsPaid($record, (bool) ($data['send_email'] ?? true));

                        Notification::make()
                            ->title('Payment approved')
                            ->success()
                            ->send();
                    }),
                Action::make('markFailed')
                    ->label('Mark failed')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Registration $record): bool => $record->isPending())
                    ->requiresConfirmation()
                    ->action(function (Registration $record, RegistrationService $registrations): void {
                        $registrations->markAsFailed($record);

                        Notification::make()
                            ->title('Marked as unsuccessful payment')
                            ->danger()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('exportSelected')
                        ->label('Export selected')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records): BinaryFileResponse {
                            return Excel::download(
                                new RegistrationsExport($records->values()),
                                'icdsaia-2026-registrations-selected-'.now()->format('Ymd-His').'.xlsx',
                            );
                        }),
                    BulkAction::make('approveSelected')
                        ->label('Approve selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->form([
                            Toggle::make('send_email')
                                ->label('Send confirmation emails')
                                ->helperText('Only sends when a confirmation email has not been sent yet.')
                                ->default(false),
                        ])
                        ->action(function (Collection $records, array $data, RegistrationService $registrations): void {
                            $count = 0;

                            $records
                                ->filter(fn (Registration $record): bool => $record->isPending())
                                ->each(function (Registration $record) use ($registrations, $data, &$count): void {
                                    $registrations->markAsPaid($record, (bool) ($data['send_email'] ?? false));
                                    $count++;
                                });

                            Notification::make()
                                ->title("Approved {$count} registration(s)")
                                ->success()
                                ->send();
                        }),
                    DeleteBulkAction::make()
                        ->label('Delete selected')
                        ->requiresConfirmation()
                        ->modalHeading('Delete selected registrations')
                        ->modalDescription('This will permanently delete the selected registrations. This action cannot be undone.'),
                ]),
            ]);
    }
}
