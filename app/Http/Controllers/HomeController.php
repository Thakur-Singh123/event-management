<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index() {
        //Get auth detail
        $user_detail = Auth::user();
        //Check if user type admin or not
        if ($user_detail->user_type == 'Admin') {
            return redirect('admin/dashboard');
        //Check if user type organizer or not
        } elseif ($user_detail->user_type == 'Organizer') {
            return redirect('organizer/dashboard'); 
        //Check if user type attendee or not
        } elseif($user_detail->user_type == 'Attendee') {
            return redirect('attendee/dashboard');
        } else {
            return view('home');
        }
    }
}
