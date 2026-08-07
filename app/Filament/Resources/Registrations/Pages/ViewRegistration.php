<?php

namespace App\Filament\Resources\Registrations\Pages;

use App\Filament\Resources\Registrations\RegistrationResource;
use App\Models\Registration;
use App\Services\RegistrationService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewRegistration extends ViewRecord
{
    protected static string $resource = RegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approvePayment')
                ->label('Approve payment')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn (): bool => $this->record instanceof Registration && $this->record->isPending())
                    ->form([
                        Toggle::make('send_email')
                            ->label('Send confirmation email')
                            ->default(fn (): bool => ! ($this->record instanceof Registration && $this->record->confirmation_email_sent_at)),
                    ])
                    ->requiresConfirmation()
                    ->action(function (array $data, RegistrationService $registrations): void {
                        /** @var Registration $record */
                        $record = $this->record;
                        $this->record = $registrations->markAsPaid($record, (bool) ($data['send_email'] ?? true));

                        Notification::make()
                            ->title('Payment approved')
                            ->success()
                            ->send();
                    }),
            Action::make('markFailed')
                ->label('Mark failed')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn (): bool => $this->record instanceof Registration && $this->record->isPending())
                ->requiresConfirmation()
                ->action(function (RegistrationService $registrations): void {
                    /** @var Registration $record */
                    $record = $this->record;
                    $this->record = $registrations->markAsFailed($record);

                    Notification::make()
                        ->title('Marked as unsuccessful payment')
                        ->danger()
                        ->send();
                }),
            Action::make('resendEmail')
                ->label('Resend confirmation email')
                ->icon('heroicon-o-envelope')
                ->color('gray')
                ->requiresConfirmation()
                ->action(function (RegistrationService $registrations): void {
                    /** @var Registration $record */
                    $record = $this->record;
                    $registrations->sendConfirmationEmail($record, force: true);

                    Notification::make()
                        ->title('Confirmation email sent')
                        ->success()
                        ->send();
                }),
            EditAction::make(),
        ];
    }
}
