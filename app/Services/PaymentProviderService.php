<?php

namespace App\Services;

class PaymentProviderService
{
    /**
     * Simulate a call to Iyzico/Bank to verify the merchant.
     * In a real scenario, this would make an HTTP request.
     */
    public function verifyMerchant(string $identityNumber, string $name, string $iban): array
    {
        // SIMULATION:
        // We simulate a delay to make it feel real.
        // sleep(1); // Optional: removed for speed in dev, but in production this takes time.

        // Logic: Accept if the name contains at least 2 words (First Last).
        // In a real API, the bank returns "MATCH" or "NO_MATCH".
        
        $nameParts = explode(' ', trim($name));
        
        if (count($nameParts) < 2) {
            return [
                'status' => false,
                'message' => 'Bank rejected the name. Please enter your full name as it appears on your bank account.',
            ];
        }

        return [
            'status' => true,
            'message' => 'Merchant identity verified successfully by the bank.',
        ];
    }
}
