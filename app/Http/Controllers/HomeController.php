<?php

namespace App\Http\Controllers;

use App\Models\JobSeekerDetailed;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $districts = JobSeekerDetailed::select('district_name')
            ->distinct()
            ->orderBy('district_name')
            ->pluck('district_name')
            ->toArray();
        
        // Debug: cek apakah data ada (hapus setelah jadi)
        // dd($districts);
        
        return view('home', ['districts' => $districts]);
    }
    
}