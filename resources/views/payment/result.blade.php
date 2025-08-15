@extends('layouts.main',
['title' => 'Payment: Result'])
 
@section('content')
<div id="app-cmp-main-content">
    <style>
        .-cl-result {
            display: inline-block;
            width: 14ch;
        }
 
        .-cl-total {
            font-weight: bold;
            text-decoration: underline double;
        }
 
        .-cl-message {
            font-style: italic;
        }
    </style>
    <main>
        <dl class="app-cmp-data-detail">
            @if($hasVat)
 
            <dt>Price Exclude VAT</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($priceExcludeVat, 2) }}</span>
            </dd>
 
            <dt>VAT Cost (7%)</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($vatCost, 2) }}</span>
            </dd>
 
            <dt>Price Include VAT </dt>
            <dd>
                <span class="app-cl-number -cl-result -cl-total">{{ number_format($priceIncludeVat, 2) }}</span>
            </dd>
 
            @else
 
            <dt>Price Exclude VAT</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($priceExcludeVat, 2) }}</span>
            </dd>
 
            <dt></dt>
            <dd>
                <span class="-cl-message">No VAT</span>
            </dd>
 
            @endif
 
            @if($hasTax)
 
            <dt>Tax Cost ({{ (int)$taxRate }}%) </dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($taxCost, 2) }}</span>
            </dd>
 
            @else
 
            <dt></dt>
            <dd>
                <span class="-cl-message">No Tax</span>
            </dd>
 
 
            @endif
 
 
 
 
            <dt>Payment</dt>
            <dd>
                <span class="app-cl-number -cl-result -cl-total">{{ number_format($payment, 2) }}</span>
            </dd>
        </dl>
    </main>
</div>
@endsection