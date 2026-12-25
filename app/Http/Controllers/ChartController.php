<?php

namespace App\Http\Controllers;

use App\Models\JobSeekerDetailed;
use Illuminate\Http\Request;

class ChartController extends Controller
{
    public function index()
    {
        $districts = JobSeekerDetailed::select('district_name')
            ->distinct()
            ->pluck('district_name')
            ->toArray();
            
        return view('charts', compact('districts'));
    }
    
    public function getChartData(Request $request)
    {
        $district = $request->district;
        $data = JobSeekerDetailed::where('district_name', $district)->get();
        
        $result = [];
        foreach ($data as $item) {
            $result[$item->education_level] = [
                'male' => $item->male_seekers,
                'female' => $item->female_seekers,
                'total' => $item->total_seekers
            ];
        }
        
        return response()->json($result);
    }
}