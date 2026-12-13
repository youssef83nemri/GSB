<?php

use Outils\Utilitaires;

$idVisiteur = $_SESSION['id'];

$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$recherche = filter_input(INPUT_GET, 'recherche', FILTER_SANITIZE_FULL_SPECIAL_CHARS);



switch ($action) {
    case 'validerFrais':
        // le visiteur choisi arrive ici en GET (formulaire de choix du visiteur)
        $choixVisiteur = filter_input(INPUT_GET, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        if ($recherche) {
            $lesVisiteurs = $pdo->getVisiteurRecherche($recherche);
        }
        if ($choixVisiteur) {
            // mois pour lesquels ce visiteur a une fiche de frais
            $lesMois = $pdo->getLesMoisDisponibles($choixVisiteur);
        }
        include PATH_VIEWS . 'v_validerFicheFrais.php';
        break;

    case 'afficherFraisComptable':
        $lesFrais = filter_input(INPUT_POST, 'lesFrais', FILTER_DEFAULT, FILTER_FORCE_ARRAY);
        $choixVisiteur = filter_input(INPUT_POST, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        if (!$choixVisiteur) {
            $choixVisiteur = filter_input(INPUT_GET, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }
        $moisASelectionner = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        if (!$moisASelectionner) {
            $moisASelectionner = filter_input(INPUT_GET, 'lstMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }
        $lesMois = $pdo->getLesMoisDisponibles($choixVisiteur);
        $infoVisiteur = $pdo->getInfosVisiteurId($choixVisiteur);
        
        
        $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($choixVisiteur, $moisASelectionner);
        $lesFraisForfait = $pdo->getLesFraisForfait($choixVisiteur, $moisASelectionner);
        $lesInfosFicheFrais = $pdo->getLesInfosFicheFrais($choixVisiteur, $moisASelectionner);
        include PATH_VIEWS . 'v_validerFicheFrais.php';
        include PATH_VIEWS . 'v_afficherFraisComptable.php';
        break;

    case 'refuserFrais':
        $idFraisRefus = filter_input(INPUT_POST, 'idFrais', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $choixVisiteur = filter_input(INPUT_POST, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $moisASelectionner = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $pdo->refuserLigneHorsForfait($idFraisRefus);
        ?>
        <script>
            window.location.href = "index.php?uc=validerFrais&action=afficherFraisComptable&choixVisiteur=<?php echo $choixVisiteur ?>&lstMois=<?php echo $moisASelectionner ?>#formHF";
        </script>
        <?php
        break;

    case 'validerMajFraisForfait':
        $lesFrais = filter_input(INPUT_POST, 'lesFrais', FILTER_DEFAULT, FILTER_FORCE_ARRAY);
        $choixVisiteur = filter_input(INPUT_POST, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $moisASelectionner = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        if (Utilitaires::lesQteFraisValides($lesFrais)) {
            $pdo->majFraisForfait($choixVisiteur, $moisASelectionner, $lesFrais);
        } else {
            Utilitaires::ajouterErreur('Les valeurs des frais doivent être numériques');
            include PATH_VIEWS . 'v_erreurs.php';
        }
        $lesMois = $pdo->getLesMoisDisponibles($choixVisiteur);
        $infoVisiteur = $pdo->getInfosVisiteurId($choixVisiteur);
        $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($choixVisiteur, $moisASelectionner);
        $lesFraisForfait = $pdo->getLesFraisForfait($choixVisiteur, $moisASelectionner);
        $lesInfosFicheFrais = $pdo->getLesInfosFicheFrais($choixVisiteur, $moisASelectionner);
        include PATH_VIEWS . 'v_validerFicheFrais.php';
        include PATH_VIEWS . 'v_afficherFraisComptable.php';
        break;
    case 'validerCreationFrais':
        $choixVisiteur = filter_input(INPUT_POST, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $moisASelectionner = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $dateFrais = Utilitaires::dateAnglaisVersFrancais(
                filter_input(INPUT_POST, 'dateFrais', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $libelle = filter_input(INPUT_POST, 'libelle', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $montant = filter_input(INPUT_POST, 'montant', FILTER_VALIDATE_FLOAT);
        Utilitaires::valideInfosFrais($dateFrais, $libelle, $montant);
        if (Utilitaires::nbErreurs() != 0) {
            include PATH_VIEWS . 'v_erreurs.php';
        } else {
            $pdo->creeNouveauFraisHorsForfait($choixVisiteur, $moisASelectionner, $libelle, $dateFrais, $montant);
        }
        ?>
        <script>
            window.location.href = "index.php?uc=validerFrais&action=afficherFraisComptable&choixVisiteur=<?php echo $choixVisiteur ?>&lstMois=<?php echo $moisASelectionner ?>#formHF";
        </script>
        <?php
        break;
    case 'validerFiche' :
        $choixVisiteur = filter_input(INPUT_POST, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $moisASelectionner = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $pdo->setMontantRembourser($choixVisiteur, $moisASelectionner);
        $pdo->majEtatFicheFrais($choixVisiteur, $moisASelectionner, 'VA');
        ?>
        <script>
            window.location.href = "index.php?uc=validerFrais&action=afficherFraisComptable&choixVisiteur=<?php echo $choixVisiteur ?>&lstMois=<?php echo $moisASelectionner ?>";
        </script>
        <?php
        break;
}