<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Event;
use App\Models\Partner;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil semua kategori untuk filter tab button
        $categories = Category::all();

        // 2. Buat kueri dasar mengambil event aktif
        $query = Event::with('category')
            ->where('date', '>=', now())
            ->orderBy('date', 'asc');

        // 3. Filter query berdasarkan slug kategori
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $events = $query->get();

        // 4. Ambil semua data Partner untuk publik (Soal 4)
        $partners = Partner::all();

        return view('welcome', compact('events', 'categories', 'partners'));
    }
}