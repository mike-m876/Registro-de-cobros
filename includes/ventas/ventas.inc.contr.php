<?php

function is_item_input_empty($item, $price){
    if(empty($item) || empty($price)){
        return true;
    } else {
        return false;
    }
}


function is_sale_input_empty($user, $item, $price, $quantity, $discount){
    if(empty($user) || empty($item) || empty($price) || empty($quantity) || empty($discount)){
        return true;
    } else {
        return false;
    }
}

function is_sale_input_negative($price, $quantity, $discount, $subtotal, $total){
    if($price < 0 || $quantity < 0 || $discount < 0 || $subtotal < 0 || $total < 0){
        return true;
    } else {
        return false;
    }
}

function is_sale_input_invalid($user, $price, $quantity, $discount, $subtotal, $total){
    if(gettype($user) !== 'integer' || gettype($price) !== 'integer' || gettype($quantity) !== 'integer'
    || gettype($discount) !== 'integer' || gettype($subtotal) !== 'integer' || gettype($total) !== 'integer'){
        return true;
    } else {
        return false;
    }
}