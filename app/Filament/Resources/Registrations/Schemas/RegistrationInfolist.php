<?php

namespace App\Filament\Resources\Registrations\Schemas;

use App\Models\Registration;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class RegistrationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Registration details')
                    ->schema([
                        Fieldset::make('Overview')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('registration_id')->label('Registration ID')->copyable(),
                                TextEntry::make('txn_ref')->label('Internal order key')->copyable(),
                                TextEntry::make('status')->badge(),
                                TextEntry::make('payment_method')->label('Payment type')->badge(),
                                TextEntry::make('created_at')
                                    ->label('Submitted at')
                                    ->dateTime('d/m/Y H:i')
                                    ->timezone('Asia/Ho_Chi_Minh'),
                                TextEntry::make('paid_at')
                                    ->dateTime('d/m/Y H:i')
                                    ->timezone('Asia/Ho_Chi_Minh')
                                    ->placeholder('-'),
                            ]),
                        Fieldset::make('Participant')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('full_name')
                                    ->label('Full name')
                                    ->formatStateUsing(fn (Registration $record): string => $record->displayName()),
                                TextEntry::make('email'),
                                TextEntry::make('paper_id')->label('Paper ID')->placeholder('-'),
                                TextEntry::make('phone')->placeholder('-'),
                                TextEntry::make('affiliation')->placeholder('-'),
                                TextEntry::make('country')->placeholder('-'),
                                TextEntry::make('passport_number')->label('Citizen ID / Passport number')->placeholder('-'),
                                TextEntry::make('home_address')->placeholder('-')->columnSpanFull(),
                                TextEntry::make('dietary_requirement')->placeholder('-'),
                                TextEntry::make('dietary_other')->placeholder('-'),
                            ]),
                        Fieldset::make('Fee')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('category')
                                    ->label('Registration period')
                                    ->formatStateUsing(fn (Registration $record): string => $record->categoryLabel()),
                                TextEntry::make('participant_type')
                                    ->label('Conference type')
                                    ->formatStateUsing(fn (Registration $record): string => $record->participantTypeLabel()),
                                TextEntry::make('amount_usd')->label('Conference fee (USD)'),
                                TextEntry::make('amount_vnd')
                                    ->label('Conference fee (VND)')
                                    ->formatStateUsing(fn ($state): string => number_format((int) $state)),
                                TextEntry::make('processing_fee_usd')->label('Platform fee (USD)'),
                                TextEntry::make('processing_fee_vnd')
                                    ->label('Platform fee (VND)')
                                    ->formatStateUsing(fn ($state): string => number_format((int) $state)),
                                TextEntry::make('total_amount_usd')
                                    ->label('Total payable (USD)')
                                    ->formatStateUsing(fn (Registration $record): string => number_format($record->payableUsd(), 2)),
                                TextEntry::make('total_amount_vnd')
                                    ->label('Total payable (VND)')
                                    ->formatStateUsing(fn (Registration $record): string => number_format($record->payableVnd())),
                            ]),
                        Fieldset::make('Bank details (participant)')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('bank_name')->placeholder('-'),
                                TextEntry::make('swift_code')->placeholder('-'),
                                TextEntry::make('bank_account_number')->placeholder('-'),
                                TextEntry::make('account_holder_name')->placeholder('-'),
                                TextEntry::make('iban')->placeholder('-'),
                            ]),
                        Fieldset::make('Invoice & certificate')
                            ->columns(2)
                            ->schema([
                                IconEntry::make('invoice_required')->boolean(),
                                IconEntry::make('certificate_required')->boolean(),
                                TextEntry::make('invoice_name')->placeholder('-'),
                                TextEntry::make('invoice_tax_code')->placeholder('-'),
                                TextEntry::make('invoice_address')->placeholder('-')->columnSpanFull(),
                            ]),
                        Fieldset::make('Documents')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('passport_path')
                                    ->label('Citizen ID / Passport')
                                    ->formatStateUsing(fn (?string $state): string => $state ? 'Download' : '-')
                                    ->url(fn (?string $state): ?string => $state ? Storage::disk('public')->url($state) : null)
                                    ->openUrlInNewTab()
                                    ->placeholder('-'),
                                TextEntry::make('student_proof_path')
                                    ->label('Student proof')
                                    ->formatStateUsing(fn (?string $state): string => $state ? 'Download' : '-')
                                    ->url(fn (?string $state): ?string => $state ? Storage::disk('public')->url($state) : null)
                                    ->openUrlInNewTab()
                                    ->placeholder('-'),
                                TextEntry::make('bank_transfer_proof_path')
                                    ->label('Bank transfer proof')
                                    ->formatStateUsing(fn (?string $state): string => $state ? 'Download' : '-')
                                    ->url(fn (?string $state): ?string => $state ? Storage::disk('public')->url($state) : null)
                                    ->openUrlInNewTab()
                                    ->placeholder('-'),
                                TextEntry::make('proof_upload_link')
                                    ->label('Proof upload link (send to registrant)')
                                    ->state(fn (Registration $record): ?string => $record->isBankTransfer() && ! $record->isFree() ? $record->bankTransferProofUploadUrl() : null)
                                    ->copyable()
                                    ->limit(60)
                                    ->placeholder('-')
                                    ->columnSpanFull(),
                                TextEntry::make('paypal_order_id')->placeholder('-'),
                            ]),
                    ]),
            ]);
    }
}
