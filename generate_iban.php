<?php

function generateIban() {
    // 1. Create the BBAN (Bank Code + Account Number) - 22 digits for TR
    // Example: Bank 00062 (Garanti), Account random
    $bban = '00062' . '0' . str_pad(mt_rand(1, 99999999999), 16, '0', STR_PAD_LEFT);
    
    // 2. Prepare string for Mod97: BBAN + CountryCode(TR) + '00'
    // TR = 29 27
    $temp = $bban . '2927' . '00';
    
    // 3. Mod97
    $mod = bcmod($temp, '97');
    
    // 4. Calculate Checksum: 98 - Mod
    $checksum = 98 - $mod;
    $checksum = str_pad($checksum, 2, '0', STR_PAD_LEFT);
    
    return 'TR' . $checksum . $bban;
}

echo generateIban();
?>
