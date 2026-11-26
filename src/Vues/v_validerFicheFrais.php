<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
?>

<div>
    <form method="GET">
        <input type="hidden" name="uc" value="validerFrais">
        <input type="hidden" name="action" value="validerFrais">
        <input class="barre_recherche" name ="recherche" type="text" placeholder="recherche" >
    </form>
</div>

<form action="index.php?uc=validerFrais&action=afficherFrais" method="post" role="form"> </form>
<label for="choixVisiteur" accesskey="n"> choisir le visiteur </label>
<select id="lstVisiteur" name="lstVisiteur" class="form-control">
    <?php
    foreach ($lesVisiteurs as $visiteur) {
        ?> <option selected value="<?php echo $visiteur['nom'] . $visiteur['prenom'] ?>"><?php echo $visiteur['nom'] . " " . $visiteur['prenom'] ?></option> <?php
    }
    ?>
</select>
<div class="col-md-4">
    <h3>Sélectionner un mois : </h3>
</div>
<div class="form-control">
    <label for="lstMois" accesskey="n">Mois : </label>
    <select id="lstMois" name="lstMois" class="form-control">
        <?php
        foreach ($lesMois as $unMois) {
            $mois = $unMois['mois'];
            $numAnnee = $unMois['numAnnee'];
            $numMois = $unMois['numMois'];
            if ($mois == $moisASelectionner) {
                ?>
                <option selected value="<?php echo $mois ?>">
                    <?php echo $numMois . '/' . $numAnnee ?> </option>
                <?php
            } else {
                ?>
                <option value="<?php echo $mois ?>">
                    <?php echo $numMois . '/' . $numAnnee ?> </option>
                <?php
            }
        }
        ?>    

    </select>
</div>