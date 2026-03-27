<?php
session_start();

// Supprimer toutes les variables de session
session_unset();

// Détruire la session
session_destroy();

// Rediriger vers le formulaire de connexion
header("Location: formulaire.php");
exit();