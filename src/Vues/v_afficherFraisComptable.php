<?php
/**
 * Vue Liste des frais au forfait
 *
 * PHP Version 8
 *
 * @category  PPE
 * @package   GSB
 * @author    Réseau CERTA <contact@reseaucerta.org>
 * @author    José GIL <jgil@ac-nice.fr>
 * @copyright 2026 Réseau CERTA
 * @license   Réseau CERTA
 * @version   GIT: <0>
 * @link      http://www.reseaucerta.org Contexte « Laboratoire GSB »
 * @link      https://getbootstrap.com/docs/3.3/ Documentation Bootstrap v3
 */
?>
<div class="row">
    <h2>Valider la fiche de
        <?php echo $infoVisiteur['prenom'] . ' ' . $infoVisiteur['nom'] ?>
        du mois :
        <?php
        $numAnnee = substr($moisASelectionner, 0, 4);
        $numMois = substr($moisASelectionner, 4, 2);
        echo $numMois . '-' . $numAnnee;
        ?>
    </h2>

    <h3>Eléments forfaitisés</h3>
    <div class="col-md-4">
        <form method="post" action="index.php?uc=validerFrais&action=validerMajFraisForfait" role="form">
            <input type="hidden" name="choixVisiteur" value="<?php echo $choixVisiteur ?>">
            <input type="hidden" name="lstMois" value="<?php echo $moisASelectionner ?>">
            <fieldset>
                <?php
                foreach ($lesFraisForfait as $unFrais) {
                    $idFrais = $unFrais['idfrais'];
                    $libelle = $unFrais['libelle'];
                    $quantite = $unFrais['quantite'];
                    ?>
                    <div class="form-control" style="margin-top: 10px;">
                        <label for="<?php echo $idFrais ?>"><?php echo $libelle ?></label>
                        <input type="text"
                               id="<?php echo $idFrais ?>"
                               name="lesFrais[<?php echo $idFrais ?>]"
                               size="10"
                               maxlength="5"
                               value="<?php echo $quantite ?>"
                               class="form-control">
                    </div>
                    <?php
                }
                ?>
                <button style="margin-top: 10px;" class="btn btn-success" type="submit">corriger</button>
                <button style="margin-top: 10px;" class="btn btn-danger" type="reset">réinitialiser</button>
            </fieldset>
        </form>
    </div>
</div>
<hr>
<div class="row">
    <div class="card card-body">
        <div class="card-header">Descriptif des éléments hors forfait</div>
        <table class="table table-bordered table-responsive">
            <thead>
                <tr>
                    <th class="date">Date</th>
                    <th class="libelle">Libellé</th>
                    <th class="montant">Montant</th>
                    <th class="action">&nbsp;</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($lesFraisHorsForfait as $unFraisHorsForfait) {
                    $libelle = $unFraisHorsForfait['libelle'];
                    $date = $unFraisHorsForfait['date'];
                    $montant = $unFraisHorsForfait['montant'];
                    $id = $unFraisHorsForfait['id'];
                    ?>
                    <tr>
                        <td><?php echo $date ?></td>
                        <td><?php echo $libelle ?></td>
                        <td><?php echo $montant ?></td>
                        <td>
                            <form id="formHF" action="index.php?uc=validerFrais&action=refuserFrais" method="POST">
                                <input type="hidden" name="idFrais" value="<?php echo $id ?>">
                                <input type="hidden" name="choixVisiteur" value="<?php echo $choixVisiteur ?>">
                                <input type="hidden" name="lstMois" value="<?php echo $moisASelectionner ?>">
                                <button class="nav-link active" type="submit" 
                                        onclick="return confirm('Voulez-vous vraiment refuser ce frais ?');">
                                    Refuser ce frais
                                </button>

                            </form>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <h3>Nouvel élément hors forfait</h3>
    <div class="col-md-4">
        <form action="index.php?uc=validerFrais&action=validerCreationFrais"
              method="post" role="form">
            <input type="hidden" name="choixVisiteur" value="<?php echo $choixVisiteur ?>">
            <input type="hidden" name="lstMois" value="<?php echo $moisASelectionner ?>">
            <div class="form-control" style="margin-top: 10px;">
                <label for="txtDateHF">Date (jj/mm/aaaa): </label>
                <input type="date" id="txtDateHF" name="dateFrais" class="form-control">
            </div>
            <div class="form-control" style="margin-top: 10px;">
                <label for="txtLibelleHF">Libellé</label>
                <input type="text" id="txtLibelleHF" name="libelle" class="form-control">
            </div>
            <div class="form-control" style="margin-top: 10px;">
                <label for="txtMontantHF">Montant : </label>
                <div class="input-group">
                    <span class="input-group-prepend">€</span>
                    <input type="text" id="txtMontantHF" name="montant" class="form-control" value="">
                </div>
            </div>
            <button style="margin-top: 10px;" class="btn btn-success" type="submit">Ajouter</button>
        </form>
    </div>
</div>

<?php
if ($lesInfosFicheFrais['idEtat'] == "CL") {
    ?> 
    <form action="index.php?uc=validerFrais&action=validerFiche" method="post">
        <input type="hidden" name="choixVisiteur" value="<?php echo $choixVisiteur ?>">
        <input type="hidden" name="lstMois" value="<?php echo $moisASelectionner ?>">
        <button style="margin-top: 10px;" class="btn btn-success" type="submit"
                onclick="return confirm('Voulez-vous vraiment valider cette fiche de frais ?');">valider la fiche</button>
    </form>  
    <?php
} else {
    ?> 
    <p> cette fiche n'est pas en etat d'être validée </p> 
    <h3>Etat de la fiche : <?php echo $lesInfosFicheFrais['libEtat'] ?> </h3>

    <?php
}
?>

