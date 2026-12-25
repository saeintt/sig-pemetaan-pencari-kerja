<?php

namespace App\Http\Controllers;

use App\Models\JobSeekerDetailed;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\JobSeekersExport;

class AdminController extends Controller
{
    public function index()
    {
        $data = JobSeekerDetailed::orderBy('district_name')
            ->orderBy('education_level')
            ->get();
        
        $districts = JobSeekerDetailed::select('district_name')
            ->distinct()
            ->pluck('district_name');
        
        $educationLevels = ['SD', 'SMP', 'SMA', 'S1'];
        
        return view('admin.edit', compact('data', 'districts', 'educationLevels'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:job_seekers_detailed,id',
            'male_seekers' => 'required|integer|min:0',
            'female_seekers' => 'required|integer|min:0',
        ], [
            'male_seekers.required' => 'Jumlah laki-laki wajib diisi.',
            'male_seekers.integer' => 'Jumlah laki-laki harus berupa angka.',
            'male_seekers.min' => 'Jumlah laki-laki tidak boleh negatif.',
            'female_seekers.required' => 'Jumlah perempuan wajib diisi.',
            'female_seekers.integer' => 'Jumlah perempuan harus berupa angka.',
            'female_seekers.min' => 'Jumlah perempuan tidak boleh negatif.',
        ]);

        $data = JobSeekerDetailed::find($request->id);
        $data->male_seekers = $request->male_seekers;
        $data->female_seekers = $request->female_seekers;
        $data->total_seekers = $request->male_seekers + $request->female_seekers;
        $data->save();

        return redirect()->back()->with('success', 'Data berhasil diupdate!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'district_name' => 'required|string|unique:job_seekers_detailed,district_name',
            'sd_male' => 'required|integer|min:0',
            'sd_female' => 'required|integer|min:0',
            'smp_male' => 'required|integer|min:0',
            'smp_female' => 'required|integer|min:0',
            'sma_male' => 'required|integer|min:0',
            'sma_female' => 'required|integer|min:0',
            's1_male' => 'required|integer|min:0',
            's1_female' => 'required|integer|min:0',
        ], [
            'district_name.required' => 'Nama kecamatan wajib diisi.',
            'district_name.unique' => 'Nama kecamatan ini sudah ada dalam database.',
            'sd_male.required' => 'Jumlah laki-laki SD wajib diisi.',
            'sd_male.integer' => 'Jumlah laki-laki SD harus berupa angka.',
            'sd_male.min' => 'Jumlah laki-laki SD tidak boleh negatif.',
            'sd_female.required' => 'Jumlah perempuan SD wajib diisi.',
            'sd_female.integer' => 'Jumlah perempuan SD harus berupa angka.',
            'sd_female.min' => 'Jumlah perempuan SD tidak boleh negatif.',
            'smp_male.required' => 'Jumlah laki-laki SMP wajib diisi.',
            'smp_male.integer' => 'Jumlah laki-laki SMP harus berupa angka.',
            'smp_male.min' => 'Jumlah laki-laki SMP tidak boleh negatif.',
            'smp_female.required' => 'Jumlah perempuan SMP wajib diisi.',
            'smp_female.integer' => 'Jumlah perempuan SMP harus berupa angka.',
            'smp_female.min' => 'Jumlah perempuan SMP tidak boleh negatif.',
            'sma_male.required' => 'Jumlah laki-laki SMA wajib diisi.',
            'sma_male.integer' => 'Jumlah laki-laki SMA harus berupa angka.',
            'sma_male.min' => 'Jumlah laki-laki SMA tidak boleh negatif.',
            'sma_female.required' => 'Jumlah perempuan SMA wajib diisi.',
            'sma_female.integer' => 'Jumlah perempuan SMA harus berupa angka.',
            'sma_female.min' => 'Jumlah perempuan SMA tidak boleh negatif.',
            's1_male.required' => 'Jumlah laki-laki S1 wajib diisi.',
            's1_male.integer' => 'Jumlah laki-laki S1 harus berupa angka.',
            's1_male.min' => 'Jumlah laki-laki S1 tidak boleh negatif.',
            's1_female.required' => 'Jumlah perempuan S1 wajib diisi.',
            's1_female.integer' => 'Jumlah perempuan S1 harus berupa angka.',
            's1_female.min' => 'Jumlah perempuan S1 tidak boleh negatif.',
        ]);

        $levels = [
            'SD' => [$request->sd_male, $request->sd_female],
            'SMP' => [$request->smp_male, $request->smp_female],
            'SMA' => [$request->sma_male, $request->sma_female],
            'S1' => [$request->s1_male, $request->s1_female],
        ];

        foreach ($levels as $level => $values) {
            JobSeekerDetailed::create([
                'district_name' => $request->district_name,
                'education_level' => $level,
                'male_seekers' => $values[0],
                'female_seekers' => $values[1],
                'total_seekers' => $values[0] + $values[1],
            ]);
        }

        return redirect()->back()->with('success', 'Kecamatan ' . $request->district_name . ' berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $data = JobSeekerDetailed::findOrFail($id);
        $districtName = $data->district_name;
        $data->delete();

        return redirect()->back()->with('success', 'Data ' . $districtName . ' berhasil dihapus!');
    }

    public function destroyDistrict(Request $request)
    {
        $districtName = $request->district_name;
        
        if (!$districtName) {
            return redirect()->back()->with('error', 'Pilih kecamatan terlebih dahulu!');
        }
        
        JobSeekerDetailed::where('district_name', $districtName)->delete();

        return redirect()->back()->with('success', 'Semua data kecamatan ' . $districtName . ' berhasil dihapus!');
    }

    public function exportAll()
    {
        return Excel::download(new JobSeekersExport(), 'semua_data_pencari_kerja.xlsx');
    }

    public function exportByDistrict($district)
    {
        return Excel::download(new JobSeekersExport($district), 'data_pencari_kerja_' . $district . '.xlsx');
    }
}