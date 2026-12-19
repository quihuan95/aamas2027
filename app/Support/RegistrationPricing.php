<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RegistrationPricing
{
    public static function settings(): array
    {
        $defaults = [
            'rates'=>config('registration_fees'), 'rates_approved'=>false, 'support_email'=>'', 'hotel_terms'=>'',
            'early'=>config('aamas.early_date') ?: '2027-03-17', 'late'=>'2027-04-26',
            'swift'=>'', 'vietqr'=>'', 'gala_stock'=>null, 'deluxe_stock'=>null, 'lake_stock'=>null, 'hotel_deadline'=>null, 'codes'=>'', 'workshop_1'=>'', 'workshop_2'=>'', 'dc_emails'=>'', 'usd_vnd'=>null, 'gala'=>135, 'limit'=>5, 'extra'=>null, 'pickup'=>null, 'dropoff'=>null,
            'Deluxe'=>null, 'Deluxe Lake View'=>null, 'main_policy'=>'pending',
        ];
        $defaults['rates']['Local / LMIC'] = array_fill_keys(array_keys($defaults['rates']['Regular']), [null,null,null]);
        if (!Schema::hasTable('registration_settings')) return $defaults;
        $value = DB::table('registration_settings')->where('key','registration')->value('value');
        return array_replace($defaults, $value ? json_decode($value,true,flags:JSON_THROW_ON_ERROR) : []);
    }

    public static function remainingGalaTickets(array $settings): int
    {
        $limit = (int)$settings['limit'];
        if (!is_numeric($settings['gala_stock'])) return $limit;
        $used = DB::table('registration_allocations as a')->join('delegate_charges as c','c.id','=','a.charge_id')
            ->where('a.item','Gala')->where(fn ($q)=>$q->whereNotNull('c.paid_at')->orWhere('a.expires_at','>',now()))
            ->sum('a.quantity');
        return min($limit,max(0,$settings['gala_stock']-$used));
    }

    public static function codes(array $settings): array
    {
        $codes = [];
        foreach (preg_split('/\R/', $settings['codes'] ?? '') as $line) {
            [$code,$email,$amount] = array_pad(array_map('trim',explode(',',$line)),3,'');
            if ($code !== '') $codes[$code] = ['email'=>strtolower($email),'amount'=>is_numeric($amount) ? max(0,(float)$amount) : null];
        }
        return $codes;
    }

    public static function quote(array $steps, ?string $memberEmail = null): array
    {
        $settings = self::settings();
        $today = CarbonImmutable::now('Etc/GMT+12')->toDateString();
        $index = $today <= $settings['early'] ? 0 : ($today <= $settings['late'] ? 1 : 2);
        $period = ['Early','Late','On-site'][$index];
        $category = $steps[3]['category'] ?? '';
        $group = ['Industry'=>'Regular','Retired'=>'Student','Student/Retired'=>'Student'][$category] ?? $category;
        $rateGroup = ($category === 'Student' && ($steps[3]['proof_status'] ?? '') === 'rejected') ? 'Regular' : $group;
        $package = $steps[5]['package'] ?? '';
        $rows = [];
        $add = function (string $label, int $qty, $unit) use (&$rows) {
            $rows[] = [$label, $qty, $unit, is_numeric($unit) ? round($qty * $unit, 2) : null];
        };
        $add(implode(' · ', array_filter([($rateGroup !== $group ? $rateGroup : $category),$package,$period])), 1, $settings['rates'][$rateGroup][$package][$index] ?? null);
        if ($memberEmail && $group && $package) {
            $paidByGroup = DB::table('registration_group_members as m')->join('registration_groups as g','g.id','=','m.group_id')
                ->join('delegate_charges as c','c.id','=','g.charge_id')->whereNotNull('c.paid_at')
                ->where(['m.email'=>$memberEmail,'m.category'=>$category,'m.package'=>$package])->exists();
            $base = $settings['rates'][$group][$package][$index] ?? null;
            if ($paidByGroup && is_numeric($base)) $add(__('Covered by group registration'),1,-$base);
        }
        $services = $steps[6] ?? [];
        if ($extra = ($steps[4]['extra_paper'] ?? 0)) $add(__('Extra Paper Registration'), $extra, $settings['extra']);
        if ($tickets = ($services['guest_dinners'] ?? 0)) $add(__('Gala Dinner'), $tickets, $settings['gala']);
        if (!empty($services['transfer'])) {
            $dir = $services['transfer_direction'] ?? '';
            if ($dir !== 'Departure') $add(__('Arrival'),1,$settings['pickup']);
            if ($dir !== 'Arrival') $add(__('Departure'),1,$settings['dropoff']);
        }
        if (!empty($services['hotel'])) {
            $nights = (int) CarbonImmutable::parse($services['arrival'])->diffInDays($services['departure']);
            $add('JW Marriott · '.$services['room'].' · '.$services['arrival'].' – '.$services['departure'], $nights, $settings[$services['room']] ?? null);
        }
        if ($code = ($steps[3]['discount_code'] ?? '')) {
            $amount = self::codes($settings)[$code]['amount'] ?? null;
            $add(__('Discount').' · '.$code,1,$amount === null ? null : -min(array_sum(array_column($rows,3)), $amount));
        }
        $amounts = array_column($rows,3);
        return ['rows'=>$rows,'total'=>in_array(null,$amounts,true) ? null : array_sum($amounts)];
    }
}
