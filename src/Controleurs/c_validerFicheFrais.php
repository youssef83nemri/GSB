<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

use Outils\Utilitaires;

$idVisiteur = $_SESSION['id'];

$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$recherche = filter_input(INPUT_GET, 'recherche', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

switch ($action) {
    case 'validerFrais';
        $lesMois = ['202601', '202602', '202603', '202604', '202605', '202606', '202607', '202608', '202609', '202610', '202611', '202612'];
        if ($recherche)
            $lesVisiteurs = $pdo->getVisiteurRecherche($recherche);
        include PATH_VIEWS . 'v_validerFicheFrais.php';
        break;
        
    case 'afficherFraisComptable';
        $lesFrais = filter_input(INPUT_POST, 'lesFrais', FILTER_DEFAULT, FILTER_FORCE_ARRAY); 
        $choixVisiteur = filter_input(INPUT_POST, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $moisASelectionner = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $infoVisiteur = $pdo->getInfosVisiteurId($choixVisiteur);
        $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($choixVisiteur, $moisASelectionner);
        $lesFraisForfait = $pdo->getLesFraisForfait($choixVisiteur, $moisASelectionner);
        $lesInfosFicheFrais = $pdo->getLesInfosFicheFrais($choixVisiteur, $moisASelectionner);
    case 'validerMajFraisForfait';
        include PATH_VIEWS . 'v_validerFicheFrais.php';
        include PATH_VIEWS . 'v_afficherFraisComptable.php';
        
}