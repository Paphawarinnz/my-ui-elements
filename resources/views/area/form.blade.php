@extends('layouts.main', [
'title' => 'Area: Form',
])
 
@section('content')
<main>
    <form action="{{ route('area.result') }}" method="post">
        @csrf
        <div class="app-cmp-form-detail">
            <label for="inp-discount">Type</label>
             <span class="app-cl-options-row">
                    <label><input type="radio" name="type" value="Regtangular" />
                Regtangular</label>
                      <label><input type="radio" name="type" value="Triangle" />
                Triangle</label>
             </span>
             
            <label for="inp-discount">width</label>
            <input id="inp-discount" type="number" name="Width" step="any" required />
 
            <label for="inp-discount">Height</label>
            <input id="inp-discount" type="number" name="Height" step="any" required />
        </div>
 
        <div class="app-cmp-form-actions">
            <button type="submit">Submit</button>
        </div>
    </form>
</main>
@endsection