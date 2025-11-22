<?php
session_start();
include "includes/db.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$id = $_SESSION['user']['id'];

$nom         = $_POST['nom'];
$email       = $_POST['email'];
$telephone   = $_POST['telephone'];
$adresse     = $_POST['adresse'];
$ville       = $_POST['ville'];
$code_postal = $_POST['code_postal'];

// Mise à jour dans la base
$sql = "UPDATE users SET 
        nom=?, 
        email=?, 
        telephone=?, 
        adresse=?, 
        ville=?, 
        code_postal=?
        WHERE id=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssi", 
    $nom, 
    $email, 
    $telephone, 
    $adresse, 
    $ville, 
    $code_postal, 
    $id
);
$stmt->execute();

// Mise à jour des informations dans la session
$_SESSION['user']['nom']         = $nom;
$_SESSION['user']['email']       = $email;
$_SESSION['user']['telephone']   = $telephone;
$_SESSION['user']['adresse']     = $adresse;
$_SESSION['user']['ville']       = $ville;
$_SESSION['user']['code_postal'] = $code_postal;

// Retour au profil avec message de succès
header("Location: profil.php?success=1");
exit;
