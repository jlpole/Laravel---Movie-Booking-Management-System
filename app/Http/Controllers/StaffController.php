<?php

namespace App\Http\Controllers;

use App\Models\BookingsModel;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function staffdashboard()
    {

        return view('staff.dashboard');
    }
    

    public function staffHistory()
    {
        return view('staff.History'); // FIXED: Return the view instead of a redirect
    }
    public function staffProfile()
    {
        return view('staff.Profile'); // FIXED: Return the view instead of a redirect
    }
    public function staffmovies()
    {
        return view('staff.movies'); // FIXED: Return the view instead of a redirect
    }
    
    public function staffbook()
    {
        // Retrieve all bookings from the database
        $bookings = BookingsModel::with(['customer', 'staff'])->get();

        // Return the Blade view and pass the bookings data
        return view('staff.staffbook', compact('bookings'));
    }

}