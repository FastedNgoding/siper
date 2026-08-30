<?php 

namespace App\Services;

class NumberPhoneFormatService {
    public function numberPhoneFormat($number_phone) {
        $phone = preg_replace('/[^0-9]/', '', $number_phone);

        if (str_starts_with($phone, "0")) {
            $phone = "62" . substr($phone, 1);
        }

        return $phone;
    }
}