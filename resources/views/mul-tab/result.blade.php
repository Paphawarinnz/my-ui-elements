@extends('layouts.main', [
'title' => 'Mul Tab: Result',
])

@section('content')
<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
        padding: 8px;
        text-align: center;
    }
</style>

<main>
    <table>
  
        <tbody>
            @foreach ($table as $row)
            <tr>
                @foreach ($row as $value)
                <td>{{ $value }}</td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
</main>
@endsection