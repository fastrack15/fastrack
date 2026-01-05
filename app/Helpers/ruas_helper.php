<?php

function countUniqueNumericRuas(array $data)
{
    $angka = [];

    foreach ($data as $value) {
        // Ambil angka di awal string (contoh: "4a" → 4)
        preg_match('/^\d+/', $value, $match);

        if (!empty($match)) {
            $angka[] = $match[0];
        }
    }

    // Ambil angka unik
    return count(array_unique($angka));
}
