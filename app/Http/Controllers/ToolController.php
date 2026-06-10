<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function whatsapp()
{
    return view('tools.whatsapp-generator');
}

}
