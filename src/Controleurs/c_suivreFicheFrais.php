<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$mois = filter_input(INPUT_GET, 'moisValide', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

switch ($action) {
    case "consulterFiche" :
        $idVisiteur = filter_input(INPUT_POST, 'idemploye', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $lesInfosFicheFrais = $pdo->getLesInfosFicheFrais($idVisiteur, $mois);
        $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($idVisiteur, $mois);
        $lesFraisForfait = $pdo->getLesFraisForfait($idVisiteur, $mois);
        $numAnnee = substr($mois, 0, 4);
        $numMois = substr($mois, 4, 2);
        $libEtat = $lesInfosFicheFrais['libEtat'];
        $montantValide = $lesInfosFicheFrais['montantValide'];
        $nbJustificatifs = $lesInfosFicheFrais['nbJustificatifs'];
        $dateModif = Outils\Utilitaires::dateAnglaisVersFrancais($lesInfosFicheFrais['dateModif']);
        include PATH_VIEWS . 'v_etatFrais.php';
        include PATH_VIEWS . 'v_miseEnPayement.php';
        break;
    case 'mettreEnPaiement' :
        $idVisiteur = filter_input(INPUT_POST, 'idVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $mois = filter_input(INPUT_POST, 'mois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $pdo->majEtatFicheFrais($idVisiteur, $mois, 'RB');
        ?>
        <script>
            window.location.href = "index.php?uc=suiviFrais";
        </script>
        <?php

        break;
    default :
        $recherche = filter_input(INPUT_GET, 'recherche', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $etat = "VA";
        if ($recherche) {
            $lesVisiteurs = $pdo->getVisiteurRecherche($recherche);
            $lesMoisValide = $pdo->getFicheFraisValideRecherche($lesVisiteurs['id']);
        } else {
            $lesMoisValide = $pdo->getFicheFraisValide();
        }
        include PATH_VIEWS . 'v_suiviFicheFrais.php';
}