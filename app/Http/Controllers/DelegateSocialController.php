<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DelegateSocialController extends Controller
{
    public function start(Request $request, string $provider)
    {
        $config = config("services.$provider");
        abort_unless($config['client_id'] && $config['client_secret'],503);
        $state = Str::random(64);
        $request->session()->put('delegate_oauth',['state'=>$state,'provider'=>$provider,'expires'=>now()->addMinutes(10)->timestamp,
            'lang'=>$request->query('lang') === 'vi' ? 'vi' : 'en']);
        return redirect()->away($config['authorize'].'?'.http_build_query(['client_id'=>$config['client_id'],
            'redirect_uri'=>route('delegate.social.return',$provider),'scope'=>$config['scope'],'response_type'=>'code','state'=>$state]));
    }

    public function complete(Request $request, string $provider)
    {
        $pending = $request->session()->pull('delegate_oauth');
        abort_unless($pending && $pending['provider'] === $provider && $pending['expires'] > now()->timestamp &&
            is_string($request->query('state')) && hash_equals($pending['state'],$request->query('state')),403);
        $target = redirect()->route('delegate.show',['lang'=>$pending['lang']]);
        if (!is_string($request->query('code'))) return $target;
        $config = config("services.$provider");
        try {
            $token = Http::asForm()->acceptJson()->timeout(10)->post($config['token'],[
                'client_id'=>$config['client_id'],'client_secret'=>$config['client_secret'],'code'=>$request->query('code'),
                'grant_type'=>'authorization_code','redirect_uri'=>route('delegate.social.return',$provider),
            ])->throw()->json();
            if ($provider === 'orcid') {
                abort_unless(preg_match('/^\d{4}-\d{4}-\d{4}-\d{3}[\dX]$/D',$token['orcid'] ?? ''),422);
                $request->session()->put('delegate_orcid',$token['orcid']);
                return $target->with('social_notice',$pending['lang'] === 'vi' ? 'Đã xác thực ORCID. Xác minh email đăng ký để tiếp tục.' : 'ORCID verified. Verify your registration email to continue.');
            }
            $identity = Http::withToken($token['access_token'])->timeout(10)->get('https://openidconnect.googleapis.com/v1/userinfo')->throw()->json();
            abort_unless(($identity['email_verified'] ?? false) === true && filter_var($identity['email'] ?? '',FILTER_VALIDATE_EMAIL),403);
            $request->session()->regenerate();
            $request->session()->forget(['delegate_challenge','delegate_orcid']);
            $request->session()->put('delegate_email',strtolower($identity['email']));
            if ($request->session()->has('registration_next_invoice')) {
                return redirect()->route('delegate.account', ['lang' => $pending['lang']]);
            }
            return $target;
        } catch (\Illuminate\Http\Client\HttpClientException $e) {
            return $target->withErrors(['email'=>$pending['lang'] === 'vi' ? 'Chưa đăng nhập được. Vui lòng thử lại hoặc dùng email.' : 'Sign-in is unavailable. Please retry or use email verification.']);
        }
    }
}
