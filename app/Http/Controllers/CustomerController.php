<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use App\Models\User;
use App\Models\movie_model;
use App\Models\BookingsModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    public function landingpage()
    {
        // Fetch movies with status 'showing'
        $movies = movie_model::where('status', 'showing')->get();

        // Pass movies to the view
        return view('customer.landingpage', compact('movies'));
    }
    
    
    function showRegistrationForm()
    {
        return view('customer.register'); // Create a register.blade.php form
    }
    public function customerdashboard()
    {
        return view('customer.dashboard'); // Create a register.blade.php form
    }
    public function customerbooked()
    {
        $movies = movie_model::all(); // Fetch all movies from the database
        return view('customer.book', compact('movies')); // Pass $movies to the view
    }
public function customerprofile(){
     return view ('customer.profile');
}
public function customerhistory(){
    return view('customer.history');
}
public function bookedList()
    {
        // Check if customer is authenticated
        if (!Auth::guard('customer')->check()) {
            return redirect()->route('auth.login')->with('error', 'Please log in to view your bookings.');
        }

        // Get the authenticated user
        $user = Auth::guard('customer')->user();

        // Fetch the customer record from movies_customers table
        $customer = $user->customer;

        // Retrieve bookings for the customer with related movie data
        $bookings = BookingsModel::where('customer_id', $customer->customer_id)
            ->with('movie') // Eager load the movie relationship
            ->orderBy('booking_date', 'desc')
            ->get();

        // Pass bookings to the view
        return view('customer.bookedlist', compact('bookings'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'customer_firstname' => 'required|string|max:255',
            'customer_lastname' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:customers,phone_number',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
        ]);
    
        // Create User First
        $user = User::create([
            'username' => $request->username,
            'password' => bcrypt($request->password), // Make sure password is hashed
            'role' => 'customer',
        ]);
    
        // Create Customer
        Customer::create([
            'customer_firstname' => $request->customer_firstname,
            'customer_lastname' => $request->customer_lastname,
            'phone_number' => $request->phone_number,
            'user_id' => $user->user_id,
        ]);
    
        return redirect()->route('auth.login')->with('success', 'Registration successful! Please log in.');
    }
    


    public function showMovieSelectionForm()
{
    $movies = movie_model::all(); // Fetch all movies
    return view('customer.book', compact('movies')); // Pass movies to the view
}


public function book()
{
    $movies = movie_model::where('status', 'showing')->get(); // Fetch only "showing" movies
    return view('customer.book', compact('movies'));
}

public function bookcustomer(Request $request)
{
    $request->validate([
        'movie' => 'required|string|exists:movies,movie_name',
        'date' => 'required|date|after_or_equal:today',
        'time' => 'required|string', // Validate time field
        'ticket_quantity' => 'required|integer|min:1',
        'seat_number' => 'required|string',
        'total_amount' => 'required|numeric',
    ]);

    // Log session state before booking
    Log::info('Session before booking: ', session()->all());

    // Log authentication state before booking
    Log::info('Authentication state before booking: ', ['authenticated' => auth()->guard('customer')->check()]);

    if (!auth()->guard('customer')->check()) {
        return redirect()->back()->withErrors(['error' => 'Customer not authenticated.']);
    }

    // Get the authenticated user (from movies_users table)
    $user = auth()->guard('customer')->user();

    // Fetch the customer record from movies_customers table using user_id
    $customer = Customer::where('user_id', $user->user_id)->first();

    // Get movie details
    $movie = movie_Model::where('movie_name', $request->movie)->first();
    if (!$movie) {
        return redirect()->back()->withErrors(['error' => 'Movie not found.']);
    }

    // Check for already booked seats
    $existingSeats = BookingsModel::where('movie_id', $movie->movie_id)
        ->where('watching_date', $request->date)
        ->where('watching_time', $request->time) // Include time in the query
        ->pluck('seat_number')
        ->flatMap(fn($seats) => explode(',', $seats))
        ->toArray();

    $selectedSeats = explode(',', $request->seat_number);
    if (array_intersect($existingSeats, $selectedSeats)) {
        return redirect()->back()->with('error', 'Some seats are already booked.');
    }

    // Validate total amount
    $calculatedTotal = $movie->price * $request->ticket_quantity;
    if ($calculatedTotal != $request->total_amount) {
        return redirect()->back()->withErrors(['error' => 'Invalid total amount detected.']);
    }

    // Store booking with the correct customer_id
    BookingsModel::create([
        'booking_date' => now(),
        'watching_date' => $request->date,
        'watching_time' => $request->time, // Save the time
        'movie_id' => $movie->movie_id,
        'customer_id' => $customer->customer_id,
        'staff_id' => null,
        'booking_status' => 'booked',
        'seat_number' => $request->seat_number,
        'ticket_quantity' => $request->ticket_quantity,
        'total_amount' => $calculatedTotal,
    ]);

    return redirect()->route('customer.bookedlist')->with('success', 'Booking successful!');
}
public function getBookedSeats(Request $request)
{
    $request->validate([
        'movie' => 'required|string|exists:movies,movie_name',
        'date' => 'required|date',
        'time' => 'required|string',
    ]);

    Log::info('getBookedSeats params:', $request->only(['movie', 'date', 'time']));

    $movie = movie_Model::where('movie_name', $request->movie)->first();
    if (!$movie) {
        return response()->json(['error' => 'Movie not found'], 404);
    }

    $bookedSeats = BookingsModel::where('movie_id', $movie->movie_id)
        ->where('watching_date', $request->date)
        ->where('watching_time', $request->time)
        ->pluck('seat_number')
        ->flatMap(fn($seats) => explode(',', $seats))
        ->toArray();

    Log::info('Booked seats:', ['seats' => $bookedSeats]);

    return response()->json(['booked_seats' => array_unique($bookedSeats)]);
}

}