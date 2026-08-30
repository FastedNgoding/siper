<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequestWithNumber;
use App\Http\Requests\OtpRequest;
use App\Models\User;
use App\Services\NumberPhoneFormatService;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;
use Inertia\Inertia;
use Inertia\Response;

class AuthGuardianController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/LoginNumber', [
            'status' => session('status'),
        ]);
    }

    public function store(LoginRequestWithNumber $request) {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function sendOtp(OtpRequest $request, NumberPhoneFormatService $formatNum, WhatsAppService $whatsapp)
    {
        $number_phone = $formatNum->numberPhoneFormat($request->number_phone);
        $user = User::where('number_phone', $number_phone)->first();
        if (!$user) return back()->with("error", "Nomor HP tidak terdaftar.");
        $user_id = $user->id;
        
        $otp_code = rand(100000, 999999);

        if (Redis::get("otp:{$user_id}")) return back()->with('error', 'Kamu sudah melakukan permintaan otp, coba lagi dalam 3 menit.');
        
        $wa = $whatsapp->sendMessage($number_phone, "Otp anda adalah {$otp_code}, Jangan bagikan ke siapapun!, Jika merasa bukan anda abaikan pesan ini!");

        if ($wa["status"] === false) return back()->with("error", $wa['reason']);

        Redis::setex("otp:{$user_id}", 180, $otp_code);

        return back()->with('success', 'OTP Berhasil dikirim!');
    }
}
