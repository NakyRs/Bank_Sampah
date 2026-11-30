<?php

return [
    // Nominal penarikan minimal (Rp)
    'min_tarik' => (int) env('MIN_TARIK', 10000),
    // Saldo minimal yang harus tersisa setelah penarikan (Rp)
    'saldo_minimum' => (int) env('SALDO_MINIMUM', 0),
];
