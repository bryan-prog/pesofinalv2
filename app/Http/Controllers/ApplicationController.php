<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function create()
    {
        return view('application.clients');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'last_name'   => ['required', 'string', 'max:255'],
            'first_name'  => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'age'         => ['required', 'integer', 'min:1', 'max:120'],
            'sex'         => ['required', 'in:male,female'],
            'photo'       => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:4096'],
        ]);

        $path = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('profile_photos', 'public');
        }

        Application::create([
            'last_name'          => $validated['last_name'],
            'first_name'         => $validated['first_name'],
            'middle_name'        => $validated['middle_name'] ?? null,
            'age'                => $validated['age'],
            'sex'                => $validated['sex'],
            'profile_photo_path' => $path,
        ]);

        return redirect()->to('Homepage')->with('success', 'Application submitted successfully.');
    }
}
