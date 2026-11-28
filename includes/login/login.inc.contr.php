<?php

function is_input_empty($email, $psswd){
    if(empty($email) || empty($psswd)){
        return true;
    } else {
        return false;
    }
}

function is_email_valid($email){
    if(filter_var($email, FILTER_VALIDATE_EMAIL)){
        return true;
    } else {
        return false;
    }
}

function is_psswd_valid($psswd, $hashed_psswd){
    if(password_verify($psswd, $hashed_psswd)){
        return true;
    } else {
        return false;
    }
}

