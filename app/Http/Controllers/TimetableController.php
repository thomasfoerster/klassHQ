<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TimetableController extends Controller
{
    /**
     * Display the timetable view.
     */
    public function index()
    {
        return view('timetable.index');
    }
}
