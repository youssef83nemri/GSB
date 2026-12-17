<?php
/**
 * Vue Connexion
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
    <div class="d-flex justify-content-center">
        <div class="col-md-6 col-md-offset-3">
            <h1 style="justify-self: center; margin: 15px;">
                <img src="./images/logo.jpg" class="img-fluid" 
                     alt="Laboratoire Galaxy-Swiss Bourdin" 
                     title="Laboratoire Galaxy-Swiss Bourdin">
            </h1>
            <div class="card card-header">
                <div class="card-heading">
                    <h3 style="justify-self: center; margin: 15px;" class=".card-title fs-3">Identification utilisateur</h3>
                </div>
                <div class="card-body">
                    <form role="form" method="post" 
                          action="index.php?uc=connexion&action=valideConnexion">
                        <fieldset>
                            <div class="form-control">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person-fill" viewBox="2 -1 16 16">
                                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                                        </svg>
                                        <i class="glyphicon glyphicon-user"></i>
                                    </span>
                                    <input class="form-control" placeholder="Login"
                                           name="login" type="text" maxlength="45">
                                </div>
                            </div>
                            <div class="form-control">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-lock-fill" viewBox="2 -1 16 16">
                                            <path fill-rule="evenodd" d="M8 0a4 4 0 0 1 4 4v2.05a2.5 2.5 0 0 1 2 2.45v5a2.5 2.5 0 0 1-2.5 2.5h-7A2.5 2.5 0 0 1 2 13.5v-5a2.5 2.5 0 0 1 2-2.45V4a4 4 0 0 1 4-4m0 1a3 3 0 0 0-3 3v2h6V4a3 3 0 0 0-3-3"/>
                                        </svg>
                                    </span>
                                    <input class="form-control"

                                           placeholder="Mot de passe" name="mdp"
                                           type="password" maxlength="45">
                                </div>
                            </div>
                            <input style="margin-top: 15px;"
                                   class="btn btn-lg btn-success btn-block"
                                   type="submit" value="Se connecter">
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>