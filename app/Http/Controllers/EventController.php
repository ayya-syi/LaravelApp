<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $eventsQuery = Event::with('category')->latest();

        if ($request->filled('category')) {
            $slug = $request->query('category');
            $eventsQuery->whereHas('category', function ($query) use ($slug) {
                $query->where('slug', $slug);
            });
        }

        $events = $eventsQuery->get();

        return view('welcome', compact('categories', 'events'));
    }

    public function show(\App\Models\Event $event)
    {
    // Mengambil daftar kategori untuk keperluan menu footer
        $categories = \App\Models\Category::all();
        
        // Me-render view dengan membawa data kategori dan data spesifik acara tersebut
        return view('event-detail', compact('categories', 'event'));
    }

    public function checkout($id)
    {
        $event = Event::findOrFail($id);
        return view('checkout', compact('event'));
    }
}
