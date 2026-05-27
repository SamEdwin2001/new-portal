<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class ErpSaaSController extends Controller
{

    public function index()
    {
        // $url = 'https://taxgptuae.ae';
        // $url = 'https://srv687936.hstgr.cloud/company/login';
        
        // $url = 'https://srv687936.hstgr.cloud/company/1/reports';
        
        $url = 'https://srv687936.hstgr.cloud/company/reports';
        
        return view('embed.erpsaas', compact('url'));
    }
    
}
