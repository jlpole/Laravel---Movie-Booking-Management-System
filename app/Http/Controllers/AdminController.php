<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Staff;
use App\Models\User;
use App\Models\movie_model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function admindashboard()
    {
           return view('admin.dashboard');
    }

    public function movies()
    {
        $movies = movie_model::all();
        return view('admin.movies', compact('movies'));
    }

    public function profile()
    {
        return view('admin.profile');
    }

    public function reports()
    {
        return view('admin.reports');
    }

    public function moviespage()
    {
        return view('admin.movies');
    }

    public function staff()
    {
        $staff = Staff::with('user')->get(); // Fetch staff with user data
        return view('admin.staff', compact('staff')); // Pass to view
    }

    public function storeCreateStaff(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        try {
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password), // Hash the password
                'role' => 'staff', // Set the role as staff
            ]);

            // Create the staff record
            Staff::create([
                'staff_firstname' => $request->first_name,
                'staff_lastname' => $request->last_name,
                'status' => 'active', // Default status
                'user_id' => $user->user_id, // Link to the created user
            ]);

            return redirect()->back()->with('success', 'Staff added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Username already taken.']);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'movie_name' => 'required|string|max:255',
            'movie_description' => 'required|string',
            'start_showing_days' => 'required|date',
            'duration' => 'required|integer',
            'price' => 'required|integer',
           'showing_times' => 'required|array',
            'end_showing_days' => 'required|date',
            'movie_image' => 'required|image|mimes:jpg,png,jpeg,gif|max:2048',
            'trailer_video' => 'required|file|mimes:mp4,mov,avi|max:10000',
        ]);
        
        // Get authenticated admin
        $user = Auth::guard('admin')->user();
    
        if (!$user) {
            return redirect()->back()->withErrors(['error' => 'You must be logged in to add a movie.']);
        }
    
        $trailerPath = $request->hasFile('trailer_video') ? $request->file('trailer_video')->store('trailers', 'public') : null;
        $movieImagePath = $request->hasFile('movie_image') ? $request->file('movie_image')->store('uploads/movies', 'public') : null;
        $showingTimes = $request->input('showing_times');
        // Save to database with default status "showing"
        movie_model::create([
            'movie_name' => $request->movie_name,
            'movie_description' => $request->movie_description,
            'status' => 'showing', // DEFAULT VALUE
            'start_showing_days' => $request->start_showing_days, // Fixed field name
            'end_showing_days' => $request->end_showing_days,    //
            'duration' => $request->duration,
            'price' => $request->price,
            'genre' => $request->genre,
            'showing_times' => $showingTimes, // Store as JSON
            'movie_image' => $movieImagePath,
            'trailer_video' => $trailerPath,
            'user_id' => $user->user_id,
        ]);
    
        return redirect()->back()->with('success', 'Movie created successfully.');
    }
    
    
    public function edit($id)
    {
        $movie = movie_model::findOrFail($id);
        return view('admin.movies.edit', compact('movie'));
    }

    // Update movie details
    public function update(Request $request, $id)
    {
        $movie = movie_model::findOrFail($id);
    
        // Validate status only
        $request->validate([
            'movie_status' => 'required|in:showing,not_showing',
            'showing_times' => 'required|array',
        ]);
    
        // Update only the status field
        $movie->status = $request->movie_status;
        $movie->save();
    
        return redirect()->back()->with('success', 'Movie status updated successfully.');
    }
    
    
    public function updateStaff(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,staff_id',
            'staff_firstname' => 'nullable|string|max:255',
            'staff_lastname' => 'nullable|string|max:255',
            'staff_status' => 'nullable|in:Active,Inactive',
        ]);
    
        // Find the staff by ID
        $staff = Staff::findOrFail($request->staff_id);
    
        // Only update if the field is provided, otherwise keep the existing value
        $staff->staff_firstname = $request->staff_firstname ?? $staff->staff_firstname;
        $staff->staff_lastname = $request->staff_lastname ?? $staff->staff_lastname;
        $staff->status = $request->staff_status ?? $staff->status;
    
        $staff->save(); // Save changes
    
        // Add a session flash message for success notification
        return redirect()->back()->with('success', 'Staff details updated successfully!');
    }

    public function destroy($id)
    {
        $movie = movie_model::findOrFail($id);

        // Delete associated files
        if ($movie->movie_image) {
            Storage::disk('public')->delete($movie->movie_image);
        }

        if ($movie->trailer_video) {
            Storage::disk('public')->delete($movie->trailer_video);
        }

        // Delete the movie record
        $movie->delete();

        return redirect()->back()->with('success', 'Movie deleted successfully!');
    }
}
