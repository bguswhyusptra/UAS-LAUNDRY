<?php
// config/cart.php
// SOAL 05: Konfigurasi library darryldecode/cart

return [
    /*
     * Default session key untuk penyimpanan keranjang.
     */
    'session_key' => 'kuchex_cart',

    /*
     * Kalkulasi total dengan kondisi (diskon, pajak, dsb).
     * false = hanya harga × quantity.
     */
    'order_conditions' => [],
];
