<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimetableEntry;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $entries = TimetableEntry::orderBy('day')
            ->orderBy('period')
            ->get();
        
        return view('entries.index', ['entries' => $entries]);
    }

    public function create()
    {
        return view('entries.create');
    }

    public function store(Request $request)
    {
        TimetableEntry::create([
            'day' => $request->day,
            'period' => $request->period,
            'title' => $request->title,
            'room' => $request->room
        ]);

        return redirect('/entries');
    }
}
