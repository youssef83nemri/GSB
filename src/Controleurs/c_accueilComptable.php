<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

if ($estConnecte) {
    /*include_once PATH_VIEWS . 'v_enteteComptable.php';*/
	include PATH_VIEWS . 'v_accueilComptable.php';
} else {
    include PATH_VIEWS . 'v_connexion.php';
}