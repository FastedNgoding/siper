<?php 
namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService {
    protected $token;
    protected $base_url;

    public function __construct()
    {
        $this->token = config('services.fonnte.token');
        $this->base_url = config('services.fonnte.base_url');
    }
        
    public function sendMessage($number_phone, $message) {
        $numberFormat = new NumberPhoneFormatService();
        $req = Http::withHeader(
            'Authorization', $this->token
        )->retry(2, 300)->post($this->base_url. 'send', [
            "target" => $numberFormat->numberPhoneFormat($number_phone),
            "message" => $message,
        ]);

        return $req->json();
    }
}