<?php

namespace App\Mail;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RegistrationNotices
{
    public static function draftSaved(string $email, string $lang): void
    {
        $vi = $lang === 'vi';
        $body = $vi
            ? 'Thông tin đăng ký AAMAS 2027 của bạn đã được lưu thành bản nháp. Đăng ký chỉ hoàn tất sau khi thanh toán được xác nhận. Bạn có thể tiếp tục chỉnh sửa trong My Registration: '
            : 'Your AAMAS 2027 registration details have been saved as a draft. Registration is complete only after payment is confirmed. You can continue editing in My Registration: ';
        Mail::raw($body.route('delegate.account', compact('lang')),
            fn ($message) => $message->to($email)->subject($vi ? 'AAMAS 2027 · Đã lưu bản nháp' : 'AAMAS 2027 · Registration draft saved'));
    }

    public static function cardOrder(int $chargeId, string $lang): void
    {
        $charge = DB::table('delegate_charges')->find($chargeId);
        $snapshot = json_decode(Crypt::decryptString($charge->invoice_snapshot), true, flags: JSON_THROW_ON_ERROR);
        $vi = $lang === 'vi';
        $body = $vi
            ? 'Đơn đăng ký AAMAS 2027 đã được tạo và đang chờ thanh toán thẻ. Xem trạng thái và hóa đơn: '
            : 'Your AAMAS 2027 order was created and is awaiting card payment. View its status and invoice: ';
        Mail::raw($body.route('delegate.account', compact('lang')),
            fn ($message) => $message->to($charge->email)->subject((!empty($snapshot['test_mode']) ? '[TEST] ' : '').($vi ? 'AAMAS 2027 · Đơn đăng ký đang chờ thanh toán' : 'AAMAS 2027 · Order awaiting payment')));
    }

    public static function bankOrder(int $chargeId, string $lang): void
    {
        $charge = DB::table('delegate_charges')->find($chargeId);
        $snapshot = json_decode(Crypt::decryptString($charge->invoice_snapshot), true, flags: JSON_THROW_ON_ERROR);
        $vi = $lang === 'vi';
        $subject = $vi ? 'AAMAS 2027 · Hóa đơn tạm tính và chuyển khoản' : 'AAMAS 2027 · Proforma invoice and bank transfer';
        $deadline = CarbonImmutable::parse($charge->transfer_hold_until)->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i');
        $domestic = $snapshot['billing']['payment_method'] === 'Domestic bank transfer';
        $testMode = !empty($snapshot['test_mode']);

        Mail::send('mail.registration-transfer', [
            'charge' => $charge, 'vi' => $vi, 'deadline' => $deadline, 'domestic' => $domestic, 'testMode' => $testMode,
            'swift' => $snapshot['swift'] ?? '', 'vietqr' => $snapshot['vietqr'] ?? '',
            'invoiceUrl' => route('delegate.account', ['invoice' => $chargeId, 'lang' => $lang]),
            'accountUrl' => route('delegate.account', compact('lang')),
        ], fn ($message) => $message->to($charge->email)->subject($testMode ? '[TEST] '.$subject : $subject));
    }

    public static function paymentConfirmed(int $chargeId, string $lang = 'en'): void
    {
        $charge = DB::table('delegate_charges')->find($chargeId);
        $snapshot = $charge->invoice_snapshot
            ? json_decode(Crypt::decryptString($charge->invoice_snapshot), true, flags: JSON_THROW_ON_ERROR) : [];
        $vi = $lang === 'vi';
        $account = route('delegate.account', compact('lang'));
        $body = $vi ? 'Thanh toán AAMAS 2027 đã được xác nhận.' : 'Your AAMAS 2027 payment has been confirmed.';
        $testMode = !empty($snapshot['test_mode']);
        if ($testMode) {
            $body = ($vi ? 'Giao dịch kiểm thử. Không thu tiền thật.' : 'Test transaction. No real payment was collected.')."\n".$body;
        }
        $body .= "\n".$charge->invoice_ref.' · '.number_format($charge->amount_vnd).' VND';
        if (!Str::startsWith($charge->invoice_ref, ['AAMAS27-G', 'UPGRADE-'])) {
            $id = DB::table('delegate_profiles')->where('email', $charge->email)->value('id');
            if ($id) {
                $body .= "\n".($vi ? 'Mã đăng ký: ' : 'Registration ID: ').sprintf('AAMAS27-%06d', $id);
            }
            if (!empty($snapshot['package'])) {
                $body .= "\n".($vi ? 'Gói tham dự: ' : 'Package: ').$snapshot['package'];
            }
            if (!empty($snapshot['papers'])) {
                $body .= "\n".($vi ? 'Bài đã giữ chỗ: ' : 'Covered papers: ').implode(', ', $snapshot['papers']);
            }
            $body .= "\n".($vi ? 'Mã QR, lịch và biên nhận: ' : 'QR code, calendar and receipt: ').$account;
        } else {
            $body .= "\n".($vi ? 'Xem và tải biên nhận: ' : 'View and download receipt: ').$account;
        }
        $subject = $vi ? 'AAMAS 2027 · Xác nhận thanh toán' : 'AAMAS 2027 · Payment confirmation';
        Mail::raw($body, fn ($message) => $message->to($charge->email)->subject($testMode ? '[TEST] '.$subject : $subject));
    }
}
