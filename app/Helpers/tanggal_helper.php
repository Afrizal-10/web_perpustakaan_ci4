<?php

function tanggal_indo($tanggal)
{
    if (!$tanggal || $tanggal == '0000-00-00') {
        return '-';
    }

    $bulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $explode = explode('-', $tanggal);

    return $explode[2] . ' ' . $bulan[(int)$explode[1] - 1] . ' ' . $explode[0];
}
