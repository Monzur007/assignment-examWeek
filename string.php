<?php

$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];


function countConsonants($str) {
    $consonants = "bcdfghjklmnpqrstvwxyz"; 
    $count = 0;
    $str = strtolower($str); 
    
   
    for ($i = 0; $i < strlen($str); $i++) {
        if (strpos($consonants, $str[$i]) !== false) {
            $count++; 
        }
    }
    return $count;
}

foreach ($strings as $string) {
  
    $consonantCount = countConsonants($string);
    

    $uppercaseString = strtoupper($string);
    
    echo "Original String: $string, Consonant Count: $consonantCount, Uppercase String: $uppercaseString\n";
}
?>