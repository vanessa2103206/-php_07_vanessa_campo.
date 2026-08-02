<?php

// 1. Regola Lunghezza 
function check_length($string){
    if(strlen($string) >= 8){
        return true;
    } else {
        echo "The password must contain at least 8 characters \n";
        return false;
    }
}

// 2. Regola Numero 
function check_number($string){
    for ($i=0; $i < strlen($string) ; $i++) { 
        if (is_numeric($string[$i])) {
            return true;
        }
    }
    echo "The password must contain at least one number \n";
    return false;
}

// 3. Regola Lettera Maiuscola 
function check_uppercase($string){
    for ($i=0; $i < strlen($string) ; $i++) { 
        if (ctype_upper($string[$i])) {
            return true;
        }
    }
    echo "The password must contain at least one uppercase char \n";
    return false;
}

// 4. Regola Carattere Speciale 
function check_special($string){
    $special_chars = ["!", "@", "#", "$"];
    for ($i=0; $i < strlen($string) ; $i++) { 
        if (in_array($string[$i], $special_chars)) {
            return true;
        }
    }
    echo "The password must contain at least one special character \n";
    return false;
}

// 5. Check Password Generale 
function check_password($step1, $step2, $step3, $step4){
    if($step1 && $step2 && $step3 && $step4){
        echo "Password accepted!\n";
        return true;
    } else {
        echo "Password not accepted! Try again!\n";
        return false;
    }
}


// --- METODO DI REINSERIMENTO CONTINUO (Richiesto dalla traccia) ---
while (true) {
    
    // Richiesta password in input 
    $pwd = readline("Insert your password: \n");
    echo "\n"; // Riga vuota per ordine visivo

    // Esecuzione dei 4 controlli che mostrano l'errore se falliscono
    $check_length    = check_length($pwd);
    $check_number    = check_number($pwd);
    $check_special   = check_special($pwd);
    $check_uppercase = check_uppercase($pwd);

    // Chiamata alla quinta funzione per verificare se accettare o rifiutare
    $is_valid = check_password($check_length, $check_number, $check_special, $check_uppercase);

    // Se la password viene accettata, il ciclo si interrompe e il programma finisce
    if ($is_valid == true) {
        break; 
    }
    
    echo "\n========================================\n\n";
}
