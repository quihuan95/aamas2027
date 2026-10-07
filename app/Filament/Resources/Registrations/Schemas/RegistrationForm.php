<?php

namespace App\Filament\Resources\Registrations\Schemas;

use App\Enums\PaymentMethod;
use App\Enums\RegistrationStatus;
use App\Models\Registration;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Participant')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title'),
                        TextInput::make('full_name')->required(),
                        TextInput::make('email')->email()->required(),
                        TextInput::make('paper_id')->label('Paper ID')->maxLength(100),
                        TextInput::make('phone'),
                        TextInput::make('affiliation'),
                        TextInput::make('country'),
                        TextInput::make('passport_number')->label('Citizen ID / Passport number'),
                        FileUpload::make('passport_path')
                            ->label('Citizen ID / Passport file')
                            ->disk('public')
                            ->directory(fn (?Registration $record): string => 'registrations/'.($record?->id ?? 'admin'))
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
                            ->maxSize(5120)
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                        Textarea::make('home_address')->columnSpanFull(),
                        TextInput::make('dietary_requirement'),
                        TextInput::make('dietary_other'),
                    ]),
                Section::make('Registration & payment')
                    ->columns(2)
                    ->schema([
                        TextInput::make('registration_id')->disabled(),
                        TextInput::make('txn_ref')->disabled(),
                        Select::make('category')
                            ->options(collect(config('registration.categories'))
                                ->mapWithKeys(fn (array $item, string $key): array => [$key => $item['label']])
                                ->all())
                            ->required(),
                        Select::make('participant_type')
                            ->options(collect(config('registration.participant_types'))
                                ->mapWithKeys(fn (array $item, string $key): array => [$key => $item['label']])
                                ->all())
                            ->required(),
                        Select::make('payment_method')
                            ->options(PaymentMethod::class)
                            ->required(),
                        Select::make('status')
                            ->options(RegistrationStatus::class)
                            ->required(),
                        TextInput::make('amount_usd')->numeric()->required(),
                        TextInput::make('processing_fee_usd')->numeric()->required(),
                        TextInput::make('total_amount_usd')->numeric(),
                        TextInput::make('amount_vnd')->numeric()->required(),
                        TextInput::make('processing_fee_vnd')->numeric(),
                        TextInput::make('total_amount_vnd')->numeric(),
                        DateTimePicker::make('paid_at'),
                    ]),
                Section::make('Invoice & certificate')
                    ->columns(2)
                    ->schema([
                        Toggle::make('invoice_required'),
                        Toggle::make('certificate_required'),
                        TextInput::make('invoice_name'),
                        TextInput::make('invoice_tax_code'),
                        Textarea::make('invoice_address')->columnSpanFull(),
                    ]),
            ]);
    }
}
