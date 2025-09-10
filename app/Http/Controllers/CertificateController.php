<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        return view('certificate');
    }

    public function download($id)
    {
        // Handle certificate download
        return response()->download(public_path('certificates/sample-certificate.pdf'));
    }
}
