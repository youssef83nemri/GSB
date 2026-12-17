<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
?>


<div class = "row">
    <?php if ($lesInfosFicheFrais['idEtat'] == 'VA') {
        ?>

        <form action="index.php?uc=suiviFrais&action=mettreEnPaiement" method="post" role="form">

            <input type="hidden" name="idVisiteur" value="<?php echo $idVisiteur ?>">
            <input type="hidden" name="mois" value="<?php echo $mois ?>">

            <button class="btn btn-success" type="submit"
                    onclick="return confirm('Voulez-vous vraiment mettre cette fiche en paiement ?');">
                Mettre en paiement
            </button>
        </form>

    <?php } else { ?>
    <p>Cette fiche ne peut pas être mise en paiement ,car son etat est : <?php echo $lesInfosFicheFrais['libEtat']; ?> </p>
    <?php } ?>
</div>