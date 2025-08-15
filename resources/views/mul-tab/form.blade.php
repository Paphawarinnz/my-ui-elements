@extends('layouts.main', [
'title' => 'Mul Tab: Form',
])

@section('content')
<main>
    <form action="{{ route('mul-tab.result') }}" method="get">
        @csrf
        <div class="app-cmp-form-detail">

            <label for="n">n</label>
            <select name="n" id="n">
                @for ($i = 2; $i <= 12; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
            </select>

        </div>

        <div class="app-cmp-form-actions">
            <button type="submit">Submit</button>
        </div>
    </form>
</main>
@endsection