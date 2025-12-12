<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UrunlerController extends Controller
{
    public function ceptelefonufunction()
    {
        return view('sayfalar.CepTelefonu');
    }

    public function notebookfunction()
    {
        return view('sayfalar.Notebook');
    }
    public function masaustufunction()
    {
        return view('sayfalar.Masaustu');
    }
   public function anaSayfaFunction()
    {
        return view('AnaSayfa');
    }

}
