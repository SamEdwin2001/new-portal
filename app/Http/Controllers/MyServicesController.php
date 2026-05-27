<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\VatRegistration;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class MyServicesController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();
    
        $vatRegistration = VatRegistration::where('client_id', $clientId)
            // ->whereNotNull('status')
            // ->whereNotNull('certificate_upload')
            // ->where('certificate_upload', '!=', '[]') // extra safety if it's empty json
            ->first();
    
        return view('client.myservices.vatregistration', compact('vatRegistration'));
    }
}

?>