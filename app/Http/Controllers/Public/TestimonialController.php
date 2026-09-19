<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'content' => 'required|string|min:20|max:1000',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        $fullName = trim($request->name . ' ' . $request->input('last_name', ''));

        Testimonial::create([
            'name'    => $fullName,
            'email'   => $request->email,
            'content' => $request->content,
            'rating'  => $request->rating,
            'status'  => 'pending',
        ]);

        return back()
            ->withFragment('temoignage-form')
            ->with('testimonial_success', 'Merci pour votre témoignage ! Il sera publié après validation.');
    }
}
