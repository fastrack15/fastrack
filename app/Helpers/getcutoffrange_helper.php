<?php

function getcutoffrange($frequency)
{
    switch ($frequency) {

        case 'harian':
            // KEMARIN → HARI INI
            $start = date('Y-m-d', strtotime('yesterday'));
            $end   = date('Y-m-d');
            break;

        case 'mingguan':
            // MINGGU KEMARIN → MINGGU INI (MINGGU = SUNDAY)
            $start = date('Y-m-d', strtotime('friday last week'));
            $end   = date('Y-m-d', strtotime('friday this week'));
            break;

        case 'dua mingguan':
            // 2 MINGGU KE BELAKANG → 2 MINGGU KE DEPAN (BERAKHIR DI SUNDAY)
            $start = date('Y-m-d', strtotime('sunday -2 weeks'));
            $end   = date('Y-m-d', strtotime('sunday +2 weeks'));
            break;

        case 'bulanan':
            // AKHIR BULAN KEMARIN → AKHIR BULAN INI
            $start = date('Y-m-25', strtotime('last month'));
            $end   = date('Y-m-25');
            break;

        case 'semester':
            $year  = (int) date('Y');
            $month = (int) date('m');

            if ($month <= 6) {
                $start = ($year - 1) . '-12-31';
                $end   = $year . '-06-30';
            } else {
                $start = $year . '-06-30';
                $end   = $year . '-12-31';
            }
            break;

        default:
            // fallback aman → akhir bulan kemarin s/d akhir bulan ini
            $start = date('Y-m-t', strtotime('last month'));
            $end   = date('Y-m-t');
    }

    return [$start, $end];
}




function getcutofflabel($frequency)
{
    [$start, $end] = getcutoffrange($frequency);

    return date('d M Y', strtotime($start));
}
