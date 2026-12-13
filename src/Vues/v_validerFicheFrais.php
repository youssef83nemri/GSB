<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
?>

<div>
    <label for="recherche" accesskey="n">chercher un visiteur</label>
    <form method="GET">
        <input type="hidden" name="uc" value="validerFrais">
        <input type="hidden" name="action" value="validerFrais">
        <input class="barre_recherche"
               name="recherche"
               type="text"
               placeholder="recherche">
    </form>
</div>
<?php if (!empty($lesVisiteurs)) { ?>

    <form action="index.php" method="get" role="form">
        <input type="hidden" name="uc" value="validerFrais">
        <input type="hidden" name="action" value="validerFrais">
        <input type="hidden" name="recherche" class="form-control" value="<?php echo $recherche ?>">
        <label for="choixVisiteur" accesskey="n">choisir le visiteur</label>
        <select id="choixVisiteur" name="choixVisiteur" class="form-control">

            <?php
            foreach ($lesVisiteurs as $visiteur) {
                ?>
                <option value="<?php echo $visiteur['id'] ?>"
                        <?php echo (isset($choixVisiteur) && $choixVisiteur == $visiteur['id']) ? 'selected' : ''; ?>>

                    <?php echo $visiteur['nom'] . " " . $visiteur['prenom'] ?>

                </option>
                <?php
            }
            ?>
        </select>
        <button type="submit">choisir</button>
    </form>
<?php } ?>
<?php if (!empty($lesMois)) { ?>

    <form action="index.php?uc=validerFrais&action=afficherFraisComptable" method="post" role="form">
        <input type="hidden" name="choixVisiteur" value="<?php echo $choixVisiteur ?>">
        <div class="form-group">
            <label for="lstMois" accesskey="m">Mois :</label>
            <select id="lstMois" name="lstMois" class="form-control">
                <?php
                foreach ($lesMois as $unMois) {
                    $mois = $unMois['mois'];
                    $numAnnee = $unMois['numAnnee'];
                    $numMois = $unMois['numMois'];
                    ?>
                    <option value="<?php echo $mois ?>"
                            <?php echo (isset($moisASelectionner) && $mois == $moisASelectionner) ? 'selected' : ''; ?>>
                                <?php echo $numMois . '/' . $numAnnee ?>
                    </option>
                    <?php
                }
                ?>
            </select>
        </div>
        <button type="submit">choisir</button>
    </form>
<?php } elseif (!empty($choixVisiteur)) { ?>
    <p>Ce visiteur n'a aucune fiche de frais.</p>
<?php } ?>


