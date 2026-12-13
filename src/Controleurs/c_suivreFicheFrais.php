<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */


$mois = filter_input(INPUT_GET, 'moisValide', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$idVisiteur = $_SESSION['id'];

$lesMoisValide = $pdo->getFicheFraisValide($mois);


include PATH_VIEWS . 'v_suiviFicheFrais.php';
