<?php

function isMail($mail){
    return preg_match('/^[a-zA-Z0-9._%]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $mail);
}

function isName($string){
    return preg_match('/^[a-zA-Z]{2,}$/', trim($string));
}

function isTel($tel){
    return preg_match('/^(70|75|76|77|78)[0-9]{7}$/', $tel);
}