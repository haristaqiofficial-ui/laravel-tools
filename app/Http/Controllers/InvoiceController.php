<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class InvoiceController extends Controller
{
    public function index()
    {
        return view('tools.invoice-generator');
    }
}