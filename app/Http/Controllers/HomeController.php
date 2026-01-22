<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $companyProfile = CompanyProfile::first();
        $featuredProducts = Product::active()->with('primaryPhoto')->take(6)->get();

        return view('home', compact('companyProfile', 'featuredProducts'));
    }

    public function about()
    {
        $companyProfile = CompanyProfile::first();

        return view('about', compact('companyProfile'));
    }

    public function contact()
    {
        $companyProfile = CompanyProfile::first();

        return view('contact', compact('companyProfile'));
    }
}
