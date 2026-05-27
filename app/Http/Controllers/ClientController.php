<?php

namespace App\Http\Controllers;

use App\Models\AccountList;
use App\Models\AttendanceEmployee;

use App\Models\Utility;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ClientController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    
    public function index()
    {
           return view('client.dashboard');
    }
}
