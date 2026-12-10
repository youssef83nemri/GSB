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

<form action="index.php?uc=validerFrais&action=afficherFraisComptable" method="post" role="form"> 
    <label for="choixVisiteur" accesskey="n"> choisir le visiteur </label>
    <select id="choixVisiteur" name="choixVisiteur" class="form-control">
        <?php
        foreach ($lesVisiteurs as $visiteur) {
            ?> 
            <option selected value="<?php echo $visiteur['id'] ?>">
                <?php echo $visiteur['nom'] . " " . $visiteur['prenom'] ?>
            </option> 
            <?php
        }
        ?>
    </select>

    <?php if ($recherche) { ?>
        <div class="form-group">
            <label for="lstMois" accesskey="n">Mois : </label>
            <select id="lstMois" name="lstMois" class="form-control">
                <?php
                foreach ($lesMois as $unMois) {
                    $mois = $unMois;
                    $numAnnee = substr($unMois, 0, 4);
                    $numMois = substr($unMois, 4, 2);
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
    <?php } ?>
    <button type="submit"> valider  </button>
</form>


