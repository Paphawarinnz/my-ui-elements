<?php
 
namespace App\Http\Controllers;
 
use Illuminate\View\View;
use Psr\Http\Message\ServerRequestInterface;
 
class PaymentController extends Controller
{
    function showForm(): View
    {
        return view('payment.form');
    }
 
    function showResult(ServerRequestInterface $request): View
    {
        $data = $request->getParsedBody();
       
        $price = (float)($data['price'] ?? 0);
        $hasVat = isset($data['has_vat']);
        $vatType = $data['vat_type'] ?? 'included';
        $hasTax = isset($data['has_tax']);
        $taxRate = (float)($data['tax_rate'] ?? 3);
 
       // VAT Calculation
        if ($hasVat) {
            if ($vatType === 'included') {
                $priceExcludeVat = $price * (100 / 107);
                $vatCost = $price - $priceExcludeVat;
            } else {
                $priceExcludeVat = $price;
                $vatCost = $price * (7 / 100);
            }
        } else {
            $priceExcludeVat = $price;
            $vatCost = 0;
        }
 
        // Tax Calculation
        if ($hasTax) {
            $taxCost = $priceExcludeVat * ($taxRate / 100);
        } else {
            $taxCost = 0;
        }
 
        // Final Payment
        $priceIncludeVat = $priceExcludeVat + $vatCost;
        $payment = $priceIncludeVat - $taxCost;
 
 
        return view('payment.result', [
            'price' => $price,
            'priceExcludeVat' => $priceExcludeVat,
            'vatCost' => $vatCost,
            'taxCost' => $taxCost,
            'priceIncludeVat' => $priceIncludeVat,
            'payment' => $payment,
            'hasVat' => $hasVat,
            'vatType' => $vatType,
            'hasTax'=> $hasTax,
            'taxRate' => $taxRate
        ]);
    }
}
 