<?php

function is_user_input_empty($first_name, $middle_name, $last_name, $email, $phone_number, $area){
    if(empty($first_name) || empty($middle_name) || empty($last_name) || empty($email) || empty($phone_number) || empty($area)){
        return true;
    } else {
        return false;
    }
}

function is_user_input_mismatched($first_name, $middle_name, $last_name, $email, $phone_number, $area){
    if(gettype($first_name) !== 'string' || gettype($middle_name) !== 'string' || gettype($last_name) !== 'string'
    || gettype($email) !== 'string' || gettype($phone_number) !== 'integer' || gettype($area) !== 'integer'){
        return true;
    } else {
        return false;
    }
}

function is_area_invalid($area_find){
    if(!$area_find){
        return true;
    } else {
        return false;
    }
}
