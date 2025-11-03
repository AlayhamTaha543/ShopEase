<?php

namespace App\Helpers;

use Carbon\Carbon;

class AgeHelper
{
    public static function calculateAge($birthdate)
    {
        $carbonBirthdate = Carbon::parse($birthdate);

        if (!$carbonBirthdate->isValid()) {
            return 'Invalid birthdate';
        }

        $age = Carbon::parse($carbonBirthdate->format('Y-m-d'))->age;

        $years = floor($age);
        $months = ($age - $years) * 12;
        $days = ($age - $years - floor($months / 12)) * 365;

        return sprintf(
            '%d years, %d months, and %d days',
            $years,
            floor($months),
            floor($days)
        );
    }
}
