@extends('layouts.main', [
    'title' => 'Example 01: Form',
])

@section('content')
    <main>
        <form action="{{ route('example-01.result') }}" method="post">
            @csrf
            <div class="app-cmp-form-detail">

                <label for="inp-price">Price</label>
                <input id="inp-price" type="number" name="price" step="0.25" required />

                <label for="inp-discount">Discount (%)</label>
                <input id="inp-discount" type="number" name="discount" step="any" required />
            </div>

            <div class="app-cmp-form-actions">
                <button type="submit">Submit</button>
            </div>
        </form>
    </main>
@endsection