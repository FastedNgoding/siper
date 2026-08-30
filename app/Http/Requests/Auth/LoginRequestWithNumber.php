<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Services\NumberPhoneFormatService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Redis;
use Illuminate\Validation\ValidationException;

class LoginRequestWithNumber extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'number_phone' => [
                'required',
                'numeric',
                'max_digits:15',
            ],

            'otp_code' => [
                'required',
                'digits:6',
            ],
        ];
    }

    public function authenticate(): void
    {
        $formatService = new NumberPhoneFormatService();
        $number_phone = $formatService->numberPhoneFormat($this->number_phone);
        $this->ensureIsNotRateLimited();

        $user = User::where(
            'number_phone',
            $number_phone
        )->first();

        if (!$user) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'number_phone' => 'Nomor HP tidak terdaftar.',
            ]);
        }

        $otpUser = Redis::get("otp:{$user->id}");

        if (!$otpUser || $otpUser !== $this->otp_code) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'otp_code' => 'Kode OTP tidak valid atau sudah kedaluwarsa.',
            ]);
        }

        Redis::del("otp:{$user->id}");

        RateLimiter::clear($this->throttleKey());

        Auth::login($user);
        $this->session()->regenerate();
    }

    protected function throttleKey(): string
    {
        $formatService = new NumberPhoneFormatService();
        $number_phone = $formatService->numberPhoneFormat($this->number_phone);
        return strtolower($number_phone) . '|' . $this->ip();
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        throw ValidationException::withMessages([
            'otp_code' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.',
        ]);
    }
}