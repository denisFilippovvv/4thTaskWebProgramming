<?php

function generatePassword($length) {
    $lowercase = 'abcdefghijklmnopqrstuvwxyz';
    $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $numbers = '0123456789';
    
    $allCharacters = $lowercase . $uppercase . $numbers;
    
    $shuffled = str_shuffle($allCharacters);
    
    return substr($shuffled, 0, $length);
}

echo generatePassword(10);
?>