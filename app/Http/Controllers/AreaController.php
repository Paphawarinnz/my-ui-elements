<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Psr\Http\Message\ServerRequestInterface;

class AreaController extends Controller
{
    function showForm() : View {
        return view('area.form');
    }

    function showResult(ServerRequestInterface $request): View {

       $data = $request->getParsedBody();

       $Type = $data ['type'];
       $Width = (float)$data['Width'];
       $Height = (float)$data['Height'];
       $Area = 0;

       if ($Type === 'Regtangular') {
        $Area = $Width * $Height;
       } elseif (
        $Type === 'Triangle' 
       ) {
        $Area = 0.5 * $Width*$Height;
       }
       
        return view('area.result', [
            'Type' => $Type,
            'Width' => $Width,
            'Height' => $Height,
            'Area' => $Area,
        ]);
    }
}
