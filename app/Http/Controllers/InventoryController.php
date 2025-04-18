<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display the inventory view.
     */
    public function index()
    {
        return view('inventory.index');
    }
}
