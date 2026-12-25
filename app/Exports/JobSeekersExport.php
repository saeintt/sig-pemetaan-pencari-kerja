<?php

namespace App\Exports;

use App\Models\JobSeekerDetailed;
use Maatwebsite\Excel\Concerns\FromCollection;

class JobSeekersExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return JobSeekerDetailed::all();
    }
}
