<?php

namespace App\Http\Controllers;

use App\Models\JobSeekerDetailed;
use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function index()
    {
        $jobSeekers = JobSeekerDetailed::all()->keyBy('district_name');

        // Hitung total per kecamatan dengan menjumlahkan semua tingkat pendidikan
        $totalsPerDistrict = JobSeekerDetailed::selectRaw('district_name, SUM(total_seekers) as total')
            ->groupBy('district_name')
            ->pluck('total', 'district_name');

        $chartData = [
            'labels' => $totalsPerDistrict->keys()->toArray(),
            'totals' => $totalsPerDistrict->values()->toArray(),
        ];

        return view('map', compact('jobSeekers', 'chartData'));
    }
    
    public function getDistrictDetail($districtName)
    {
        $jobSeeker = JobSeekerDetailed::where('district_name', $districtName)->first();
        
        if ($jobSeeker) {
            return response()->json([
                'success' => true,
                'data' => [
                    'district_name' => $jobSeeker->district_name,
                    'total_seekers' => $jobSeeker->total_seekers,
                    'male_seekers' => $jobSeeker->male_seekers,
                    'female_seekers' => $jobSeeker->female_seekers,
                    'registered_this_year' => $jobSeeker->registered_this_year ?? 0,
                    'placed_this_year' => $jobSeeker->placed_this_year ?? 0,
                    'placement_rate' => $jobSeeker->total_seekers > 0 
                        ? round(($jobSeeker->placed_this_year / $jobSeeker->total_seekers) * 100, 1)
                        : 0,
                    'data_year' => $jobSeeker->data_year,
                    'notes' => $jobSeeker->notes ?? ''
                ]
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ]);
    }
    
    public function getDistrictDetailWithYear(Request $request)
    {
        $district = $request->name;
        $year = $request->year ?? 2025;
        
        $data = JobSeekerDetailed::where('district_name', $district)
            ->where('data_year', $year)
            ->get();
        
        $result = [];
        $totalMale = 0;
        $totalFemale = 0;
        
        foreach ($data as $item) {
            $result[$item->education_level] = [
                'male' => $item->male_seekers,
                'female' => $item->female_seekers,
                'total' => $item->total_seekers
            ];
            $totalMale += $item->male_seekers;
            $totalFemale += $item->female_seekers;
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'district_name' => $district,
                'total_seekers' => $totalMale + $totalFemale,
                'male_seekers' => $totalMale,
                'female_seekers' => $totalFemale,
                'education_data' => $result,
                'data_year' => $year
            ]
        ]);
    }
}