<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ManagementController extends Controller
{
    public function resetpwd(): View
    {
        return view('Management.resetpwd');
    }

    public function seller(): View
    {
        return view('Management.seller_profil');
    }
}
