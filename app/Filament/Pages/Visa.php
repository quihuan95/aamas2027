<?php

namespace App\Filament\Pages;

use App\Filament\StaffPage;

class Visa extends StaffPage
{
    use \Livewire\WithFileUploads;
    protected string $view = 'filament.visa';
    public string $email = '';
    public $letter;

    public function publish(): void
    {
        abort_unless(static::canAccess(),403);
        $this->email = strtolower(trim($this->email));
        $this->validate(['email'=>'required|email|exists:delegate_profiles,email','letter'=>'required|file|mimes:pdf|max:5120']);
        $payload = \Illuminate\Support\Facades\DB::table('delegate_draft_steps')->where(['email'=>$this->email,'step'=>7])->value('payload');
        $logistics = $payload ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($payload),true) : [];
        if (empty($logistics['visa']) || (empty($logistics['before_payment']) && !\Illuminate\Support\Facades\DB::table('delegate_charges')->where('email',$this->email)->whereNotNull('paid_at')->exists())) {
            $this->addError('email','Cần yêu cầu cấp thư trước thanh toán hoặc đơn đã thanh toán.');
            return;
        }
        $path = $this->letter->store('visa-letters','local');
        abort_unless($path,503);
        \Illuminate\Support\Facades\DB::table('delegate_visa_letters')->updateOrInsert(['email'=>$this->email],[
            'verification'=>(string) \Illuminate\Support\Str::uuid(),'path'=>$path,'created_at'=>now(),'updated_at'=>now(),
        ]);
        $email = $this->email;
        dispatch(function () use ($email) {
            \Illuminate\Support\Facades\Mail::raw('Your visa invitation is available in My Registration. '.route('delegate.account'),
                fn ($mail)=>$mail->to($email)->subject('AAMAS 2027 · Visa invitation'));
        });
        $this->reset('email','letter');
    }

    protected static ?string $title = 'Thư mời visa';

    protected static ?int $navigationSort = 5;
}
