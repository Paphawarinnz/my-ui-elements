<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
 
   <title>UI Elements - {{ $title }}</title>
</head>
 
<body>
    <header id="app-cmp-main-header">
        <h1>UI Elements - <span @class($titleClesses ?? [])>{{ $title }}</span></h1>
        <nav>
            <ul class="app-cmp-links">
           
                    <a href="{{ route('example-01.form') }}">Example 01</a>
                </li>
                    <li>
                    <a href="{{ route('area.form') }}">Area</a>
                </li>
                 
                    <a href="{{ route('mul-tab.form') }}">Mul Tab</a>
               
                   
                    <a href="{{ route('payment.form') }} ">Payment</a>
                </li>
            </ul>
        </nav>
    </header>
 
    <div id="app-cmp-main-content">
        @yield('content')
    </div>
 
    <footer id="app-cmp-main-footer">
        &#xA9; Copyright Week-05, Paphawarin's UI Elements.
    </footer>
</body>
</html>