<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SellerProfileController extends Controller
{
    public function show(): View
    {
        return view('Management.seller_profil');
    }
}
