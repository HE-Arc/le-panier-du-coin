<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ManagementController extends Controller
{
    public function seller(): View
    {
        return view('Management.seller_profil');
    }
}
