@extends('layouts.main', [
    'title' => 'Payment: Form',
])
 
@section('content')
<main>
    <form action="{{ route('payment.result') }}" method="post">
        @csrf
        <div class="app-cmp-form-detail">
            <label for="inp-price">Price</label>
            <input type="number" id="inp-price" name="price" value="0" step="any" required />
           
            <span class="app-cl-lable">
                <label>
                    <input type="checkbox" name="has_vat"><b>Has VAT </b>
                    <span class="app-cl-number"><b>(7%)</b></span>
                </label>
            </span>
            <span class="app-cl-options-row">
                <label>
                    <input type="radio" name="vat_type" value="included" checked>
                    VAT included in price
                </label>
                <label>
                    <input type="radio" name="vat_type" value="excluded">
                    VAT excluded from price
                </label>
            </span>
            <span class="app-cl-lable">
                <label>
                    <input type="checkbox" name="has_tax">
                    <b>Has Tax</b>
                </label>
            </span>
            <span class="app-cl-options-row">
                <label>
                    <input type="radio" name="tax_rate" value="5">
                    <span class="app-cl-number">5%</span>
                </label>
                <label>
                    <input type="radio" name="tax_rate" value="3" checked>
                    <span class="app-cl-number">3%</span>
                </label>
                <label>
                    <input type="radio" name="tax_rate" value="2">
                    <span class="app-cl-number">2%</span>
                </label>
                <label>
                    <input type="radio" name="tax_rate" value="1">
                    <span class="app-cl-number">1%</span>
                </label>
            </span>
        </div>
        <div class="app-cmp-form-actions">
            <button type="submit">Submit</button>
        </div>
    </form>
</main>
@endsection