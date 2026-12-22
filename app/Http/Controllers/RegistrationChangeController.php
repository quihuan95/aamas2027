<?php

namespace App\Http\Controllers;

use App\Support\RegistrationPricing;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class RegistrationChangeController extends Controller
{
    public function store(Request $request, int $charge): RedirectResponse
    {
        $email = $request->session()->get('delegate_email');
        abort_unless($email, 403);
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');

        $fields = $request->validate([
            'kind' => ['required', Rule::in(array_keys(config('aamas.change_types')))],
            'details' => ['required', 'string', 'max:2000'],
            'evidence' => ['nullable', 'required_if:kind,visa_denial', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $settings = RegistrationPricing::settings();
        $start = CarbonImmutable::parse($settings['conference_start'], 'Asia/Ho_Chi_Minh');
        $now = now('Asia/Ho_Chi_Minh');
        if ($now->greaterThanOrEqualTo($start->subDays(3))) {
            throw ValidationException::withMessages(['kind' => __('Self-service changes have closed. Contact the organising committee.')]);
        }
        if ($fields['kind'] === 'transfer' && $now->greaterThan($start->subDays(7)->endOfDay())) {
            throw ValidationException::withMessages(['kind' => __('The deadline to transfer this registration has passed.')]);
        }

        $evidence = null;
        try {
            DB::transaction(function () use ($request, $charge, $email, $fields, &$evidence) {
                $order = DB::table('delegate_charges')->where(['id' => $charge, 'email' => $email])
                    ->whereNotNull('paid_at')->lockForUpdate()->firstOrFail();

                if (in_array($fields['kind'], ['cancel', 'visa_denial', 'downgrade_student'], true)) {
                    self::requireTransferOfCoverage($order);
                }
                if (DB::table('registration_change_requests')
                    ->where(['charge_id' => $charge, 'kind' => $fields['kind'], 'status' => 'pending'])->exists()) {
                    throw ValidationException::withMessages(['kind' => __('A request of this kind is already under review.')]);
                }

                $evidence = $request->file('evidence')?->store('registration-change-evidence', 'local');
                abort_if($evidence === false, 503);

                DB::table('registration_change_requests')->insert([
                    'charge_id' => $charge,
                    'kind' => $fields['kind'],
                    'details' => Crypt::encryptString($fields['details']),
                    'evidence_path' => $evidence,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
        } catch (Throwable $exception) {
            if ($evidence) {
                Storage::disk('local')->delete($evidence);
            }
            throw $exception;
        }

        return redirect()->route('delegate.account', ['lang' => app()->getLocale()])
            ->with('change_requested', __('Your change request was sent for review.'));
    }

    public static function requireTransferOfCoverage(object $order): void
    {
        $snapshot = $order->invoice_snapshot
            ? json_decode(Crypt::decryptString($order->invoice_snapshot), true, flags: JSON_THROW_ON_ERROR)
            : [];
        if (DB::table('accepted_papers')->where('registered_by_email', $order->email)
            ->whereIn('paper_id', $snapshot['papers'] ?? [])->lockForUpdate()->first()) {
            throw ValidationException::withMessages([
                'kind' => __('Transfer paper coverage before cancelling or downgrading to Student.'),
            ]);
        }
    }
}
