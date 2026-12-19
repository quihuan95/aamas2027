<?php

namespace App\Filament\Pages;

use App\Filament\StaffPage;

class Settings extends StaffPage
{
    protected static ?string $title = 'Cấu hình';

    protected string $view = 'filament.registration-settings';
    public array $values = [];

    public function mount(): void
    {
        $this->values = \App\Support\RegistrationPricing::settings();
        $this->values['rates']['Local / LMIC'] ??= array_fill_keys(array_keys(config('registration_fees.Regular')), [null,null,null]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        $rules = [
            'values.early'=>'required|date_format:Y-m-d', 'values.late'=>'required|date_format:Y-m-d|after_or_equal:values.early',
            'values.rates_approved'=>'required|boolean', 'values.support_email'=>'nullable|email|max:254', 'values.hotel_terms'=>'nullable|string|max:3000',
            'values.swift'=>'nullable|string|max:3000','values.vietqr'=>'nullable|url:https|max:2000',
            'values.codes'=>'nullable|string|max:100000', 'values.hotel_deadline'=>'nullable|date_format:Y-m-d',
            'values.gala_stock'=>'nullable|integer|min:0', 'values.deluxe_stock'=>'nullable|integer|min:0','values.lake_stock'=>'nullable|integer|min:0',
            'values.workshop_1'=>'nullable|string|max:20000','values.workshop_2'=>'nullable|string|max:20000','values.dc_emails'=>'nullable|string|max:50000',
            'values.limit'=>'required|integer|min:0|max:100', 'values.main_policy'=>'required|in:pending,A,B',
        ];
        foreach (['usd_vnd','gala','extra','pickup','dropoff','Deluxe','Deluxe Lake View'] as $key)
            $rules['values.'.$key] = ($key === 'gala' ? 'required' : 'nullable').'|numeric|min:0';
        foreach (['Regular','Student','Local / LMIC'] as $group)
            foreach (array_keys(config('registration_fees.Regular')) as $package)
                foreach ([0,1,2] as $period)
                    $rules["values.rates.$group.$package.$period"] = ($group === 'Local / LMIC' ? 'nullable' : 'required').'|numeric|min:0';
        $data = $this->validate($rules)['values'];
        \Illuminate\Support\Facades\DB::table('registration_settings')->updateOrInsert(
            ['key'=>'registration'], ['value'=>json_encode($data, JSON_THROW_ON_ERROR)]
        );
        \Filament\Notifications\Notification::make()->title('Đã lưu cấu hình')->success()->send();
    }

    protected static ?int $navigationSort = 9;
}
