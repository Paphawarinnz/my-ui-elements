<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\View\View;
use Psr\Http\Message\ServerRequestInterface;

class MultabController extends Controller

{

  function showForm(): View

    {

        return view('mul-tab.form');
        
    }

   function showResult(ServerRequestInterface $request): View

    {

        $data = $request->getQueryParams();
        $selectedNumber = (int)($data['n'] ?? 0);
        $table = [];

       

     if ($selectedNumber >= 2) {
        for ($i = 1; $i <= 12; $i++){
            $result = [];
            for ($n = 2; $n <= $selectedNumber; $n++) {
                $result[$n] = $n * $i ;
            }
            $table[$i] = $result;
        }
     }

     return view(view: 'mul-tab.result', data: [
        'selectedNumber' => $selectedNumber,
        'table' => $table,
     ]);

    }

}
 