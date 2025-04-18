<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WaitingListController extends Controller
{
    /**
     * Display the waiting list view.
     */
    public function index()
    {
        return view('waiting-list.index');
    }
}
