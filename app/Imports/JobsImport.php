<?php

namespace App\Imports;

use App\Models\JobVacancy;
use Maatwebsite \ Excel \ Concerns \ FromCollection ;
use Maatwebsite \ Excel \ Concerns \ WithHeadings ;
use Maatwebsite \ Excel \ Concerns \ WithMapping ;


class JobsImport implements FromCollection , WithHeadings , WithMapping
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function headings(array $row)
    {
        return new JobVacancy([
            'title' => $row[0],
            'description' => $row[1],
            'location' => $row[2],
            'company' => $row[3],
            'salary' => $row[4],
        ]);
    }
}
