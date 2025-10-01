<?php

use App\Models\Produit;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Créer un produit (pas depuis formulaire)
Route::get('/nouveauProduit', function () {

    $produit = new Produit();
    $produit->nomProduit = "Souris rouge";
    $produit->descProduit = "Une souris toute rouge";
    $produit->prixProduit = 15;
    $produit->save();

    return $produit;
});



//Créer un client


//créer une nouvelle commande avec ses lignes de commande et en mettant à jour la table "possède"


//Afficher la liste de tous les produits


//Affiche les informations d’un produit à partir de son identifiant entré en paramètre


//Afficher tous les produits qui ont été commandés par un client donné à partir du numéro de client entré en paramètre


//Afficher une commande avec ses lignes de commande à partir de son identifiant passé en paramètre.


//Créer un produit à partir des données d'un formulaire


//Créer un clients à partir des données d'un formulaire.


//Créer une nouvelle commande à partir des données d’un formulaire avec ses lignes de commande et en mettant à jour la table "possède".


