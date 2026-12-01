<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class PayoutController extends Controller
{
    /**
     * Display the payout settings form.
     */
    public function edit(Request $request): View
    {
        return view('payout.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's payout information.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'iban_owner' => ['required', 'string', 'min:3', 'max:255'],
            'iban' => [
                'required', 
                'string', 
                'max:34', 
                'regex:/^TR[0-9]{24}$/',
                function ($attribute, $value, $fail) {
                    if (!$this->checkIbanChecksum($value)) {
                        $fail('IBAN doğrulama kodu geçersiz. Lütfen numarayı kontrol ediniz.');
                    }
                },
            ], 
        ], [
            'iban.regex' => 'Lütfen geçerli bir Türk IBAN numarası girin (TR ile başlayan 24 hane).',
        ]);

        // Ödeme entegrasyonu devre dışı – banka/ödeme sağlayıcı doğrulaması yorumda
        // $provider = new \App\Services\PaymentProviderService();
        // $verification = $provider->verifyMerchant('11111111111', $request->iban_owner, $request->iban);
        // if (!$verification['status']) {
        //     return Redirect::back()->withErrors(['iban_owner' => $verification['message']])->withInput();
        // }

        // Kaydet (Letgo tarzı: IBAN opsiyonel, ödeme platform dışı)
        $request->user()->forceFill([
            'iban' => $request->iban,
            'iban_owner' => $request->iban_owner,
            'iban_verified_at' => now(),
        ])->save();

        return Redirect::back()->with('status', 'payout-updated');
    }

    /**
     * Validate IBAN calculating the checksum (ISO 7064 Mod 97-10).
     */
    private function checkIbanChecksum($iban)
    {
        $iban = strtoupper(str_replace(' ', '', $iban));
        
        // Move first 4 chars to the end
        $MovedChar = substr($iban, 4) . substr($iban, 0, 4);
        
        // Replace letters with numbers
        $ConvertCharArray = [
            'A'=>10, 'B'=>11, 'C'=>12, 'D'=>13, 'E'=>14, 'F'=>15, 'G'=>16, 'H'=>17, 'I'=>18, 'J'=>19, 'K'=>20, 'L'=>21, 'M'=>22,
            'N'=>23, 'O'=>24, 'P'=>25, 'Q'=>26, 'R'=>27, 'S'=>28, 'T'=>29, 'U'=>30, 'V'=>31, 'W'=>32, 'X'=>33, 'Y'=>34, 'Z'=>35
        ];
        
        $NewString = '';
        foreach (str_split($MovedChar) as $char) {
            $NewString .= isset($ConvertCharArray[$char]) ? $ConvertCharArray[$char] : $char;
        }

        // Perform Modulo 97 check on large number
        // PHP integers can't hold this large number, so we use string manipulation or bcmath if available
        // If bcmath not available, use simple string block modulo
        if (function_exists('bcmod')) {
            return bcmod($NewString, '97') == 1;
        }

        // Fallback implementation for large modulo
        $x = $NewString;
        $y = 97;
        $take = 5;
        $mod = '';

        do {
            $a = (int)$mod . substr($x, 0, $take);
            $x = substr($x, $take);
            $mod = $a % $y;
        } while (strlen($x));

        return (int)$mod === 1;
    }
}
