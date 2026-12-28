<?php

/** Tukar nombor kepada format Ringgit */
function formatRinggit(float $amount): string
{
    return 'RM ' . number_format($amount, 2);
}

/** Senarai bengkel (data contoh) */
function getWorkshops(): array
{
    return [
        ['code' => 'BKL01', 'title' => 'Asas Git & GitHub', 'hours' => 3, 'fee' => 35.00],
        ['code' => 'BKL02', 'title' => 'PHP untuk Pemula', 'hours' => 6, 'fee' => 60.00],
        ['code' => 'BKL03', 'title' => 'Bootstrap Responsif', 'hours' => 4, 'fee' => 45.50],
    ];
}

/** Kira jumlah keseluruhan yuran bengkel */
function totalFee(array $workshops): float
{
    $total = 0;

    foreach ($workshops as $w) {
        $total += $w['fee'];
    }

    return $total;
}