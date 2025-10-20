<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SolicitudMailable;

class MailController extends Controller
{
    public function showForm()
    {
        return view('welcome');
    }  

}