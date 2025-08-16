<?php

namespace App\Http\Controllers\Attendee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //functionf for show dashboard
    public function dashboard() {
        return view('attendee.dashboard');
    }
}
