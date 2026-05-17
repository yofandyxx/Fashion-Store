<?php

namespace App\Http\Controllers;

class BrandController extends Controller
{
    public function follow($brand)
    {
        return back()->with('success', 'Brand follow feature is not active yet.');
    }
}
