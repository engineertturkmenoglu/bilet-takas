<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Config;
// use Iyzipay\Options;
// use Iyzipay\Model\PaymentCard;
// use Iyzipay\Model\Buyer;
// use Iyzipay\Model\Address;
// use Iyzipay\Model\BasketItem;
// use Iyzipay\Model\BasketItemType;
// use Iyzipay\Model\Currency;
// use Iyzipay\Model\PaymentGroup;
// use Iyzipay\Model\Payment;
// use Iyzipay\Request\CreatePaymentRequest;

class IyzicoPaymentService
{
    protected $options;

    public function __construct()
    {
        // Uncomment these lines after running: composer require iyzico/iyzipay-php
        
        // $this->options = new \Iyzipay\Options();
        // $this->options->setApiKey(Config::get('services.iyzico.api_key'));
        // $this->options->setSecretKey(Config::get('services.iyzico.secret_key'));
        // $this->options->setBaseUrl(Config::get('services.iyzico.base_url'));
    }

    /**
     * Process payment via Iyzico
     */
    public function process(Order $order, array $data)
    {
        // 1. Create Request
        // $request = new \Iyzipay\Request\CreatePaymentRequest();
        // $request->setLocale(\Iyzipay\Model\Locale::TR);
        // $request->setConversationId($order->id);
        // $request->setPrice($order->total_amount); // Total User Pays
        // $request->setPaidPrice($order->total_amount); // Total Charged
        // $request->setCurrency(\Iyzipay\Model\Currency::TL);
        // $request->setInstallment(1);
        // $request->setBasketId("B" . $order->id);
        // $request->setPaymentChannel(\Iyzipay\Model\PaymentChannel::WEB);
        // $request->setPaymentGroup(\Iyzipay\Model\PaymentGroup::PRODUCT);

        // 2. Card Info
        // $paymentCard = new \Iyzipay\Model\PaymentCard();
        // $paymentCard->setCardHolderName($data['card_holder']);
        // $paymentCard->setCardNumber(str_replace(' ', '', $data['card_number']));
        // $paymentCard->setExpireMonth(explode('/', $data['expiry_date'])[0]);
        // $paymentCard->setExpireYear('20' . explode('/', $data['expiry_date'])[1]);
        // $paymentCard->setCvc($data['cvv']);
        // $paymentCard->setRegisterCard(0);
        // $request->setPaymentCard($paymentCard);

        // 3. Buyer Info
        $user = $order->buyer;
        // $buyer = new \Iyzipay\Model\Buyer();
        // $buyer->setId($user->id);
        // $buyer->setName($user->name);
        // $buyer->setSurname($user->name); // Split name in real app
        // $buyer->setGsmNumber("+905555555555"); // Get from user profile
        // $buyer->setEmail($user->email);
        // $buyer->setIdentityNumber("11111111110"); // Get from user profile (TCKN)
        // $buyer->setLastLoginDate(date('Y-m-d H:i:s'));
        // $buyer->setRegistrationDate(date('Y-m-d H:i:s'));
        // $buyer->setRegistrationAddress("N/A");
        // $buyer->setIp(request()->ip());
        // $buyer->setCity("Istanbul");
        // $buyer->setCountry("Turkey");
        // $buyer->setZipCode("34732");
        // $request->setBuyer($buyer);

        // 4. Shipping/Billing Address (Required by Iyzico)
        // $billingAddress = new \Iyzipay\Model\Address();
        // $billingAddress->setContactName($user->name);
        // $billingAddress->setCity("Istanbul");
        // $billingAddress->setCountry("Turkey");
        // $billingAddress->setAddress("N/A");
        // $billingAddress->setZipCode("34742");
        // $request->setBillingAddress($billingAddress);
        // $request->setShippingAddress($billingAddress);

        // 5. Basket Items (The Ticket)
        // $basketItems = [];
        // $item = new \Iyzipay\Model\BasketItem();
        // $item->setId($order->ticket->id);
        // $item->setName($order->ticket->title);
        // $item->setCategory1("Event Ticket");
        // $item->setItemType(\Iyzipay\Model\BasketItemType::VIRTUAL);
        // $item->setPrice($order->total_amount);
        // $basketItems[] = $item;
        // $request->setBasketItems($basketItems);

        // 6. Make Request
        // $payment = \Iyzipay\Model\Payment::create($request, $this->options);

        // 7. Handle Result
        // if ($payment->getStatus() == 'success') {
        //     return [
        //         'success' => true,
        //         'transaction_id' => $payment->getPaymentId(),
        //         'raw_result' => $payment->getRawResult()
        //     ];
        // } else {
        //     throw new \Exception($payment->getErrorMessage());
        // }

        // FOR NOW: THROW ERROR because package is missing
        throw new \Exception("Iyzico package not installed. Run 'composer require iyzico/iyzipay-php' and uncomment the code in IyzicoPaymentService.php");
    }
}
