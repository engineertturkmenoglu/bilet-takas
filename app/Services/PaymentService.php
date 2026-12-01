<?php

namespace App\Services;

use App\Models\Order;

class PaymentService
{
    /**
     * Ödeme entegrasyonu devre dışı – Letgo tarzı: ödeme satıcı-alıcı arasında, platform dışı.
     * İstenirse Iyzico / Shopier / Stripe burada kullanılabilir.
     */
    public function process(Order $order, array $data)
    {
        // Mock Payment Logic - DEVRE DIŞI
        // return [
        //     'success' => true,
        //     'transaction_id' => 'tx_' . uniqid(),
        //     'message' => 'Payment successful',
        // ];
        throw new \RuntimeException('Ödeme entegrasyonu şu an kapalı. Bilet satışı satıcı ile alıcı arasında mesajlaşma ve "Satıldı" işaretleme ile yapılmaktadır.');
    }
}
