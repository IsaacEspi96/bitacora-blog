<?php

function passwordValida($password){
    return preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,}$/', (string) $password) === 1;
}

function mensajePasswordInvalida(){
    return 'La contraseña debe tener al menos ocho caracteres, con mayúsculas, minúsculas, un número y un carácter especial, y sin espacios.';
}