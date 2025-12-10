<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\DeconnexionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VoitureController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InfoAchatController;
use App\Http\Controllers\messageController;

        Route::get('/inscription', [InscriptionController::class , 'index'])->name("affiche_form_inscription.User");
        Route::post('/store', [InscriptionController::class , 'store'])->name("traitement_inscription.User");

        Route::get('/connexion', [ConnexionController::class , 'formulaire'])->name("affiche_form_connexion.User");
        Route::post('/traitement', [ConnexionController::class , 'traitement'])->name("traitement_connexion.User");
        

Route::middleware(['auth.user'])->group(function () {
     
        Route::get('/', function () { return view('site'); });
    
        Route::get('/stocks', [UserController::class, 'allvoiture'])->name("all_voiture_disponible");
        Route::get('/search', [UserController::class, 'search'])->name("search.User");
        Route::get('/mesinformations', [UserController::class, 'afficherpersonne'])->name("affiche_info.User");
        Route::get('/index', [UserController::class, 'affichenom'])->name("affiche_nom.User");
        Route::post('/ProfilUser', [userController::class, 'ProfilUser'])->name('update.profil');// mise a jour profil

        Route::get('/index', [VoitureController::class, 'reservationVoiture'])->name("Passer_reservation.User");
        Route::post('/storeV', [VoitureController::class, 'storeV'])->name("traitement_voiture.User");
        Route::get('/searchV', [VoitureController::class, 'searchV'])->name("ChercherReservation.voiture");
        Route::get('/mescommandes', [VoitureController::class , 'allReservation'])->name("RecupReservation.voiture");
        Route::get('/mescommandes/{id}', [VoitureController::class, 'supprimereservation'])->name("supprimer.resevation");
        Route::get('/mafacture', [VoitureController::class , 'infofacture'])->name("mafacture");
       
        Route::get('/index', [messageController::class, 'index_message'])->name("afficheform_message");
        Route::post('/store_message', [messageController::class, 'store_message'])->name("traitement_message");


        Route::get('/mescommandes/{id}', [VoitureController::class, 'edit_reservations'])->name('recup_info.reservation');
        Route::put('/mescommandes/{id}', [VoitureController::class, 'update_reservations'])->name('miseajour_reservation'); //mise a jour d'une reservation
    
        Route::get('/maserati', function () { return view('maserati');});
        Route::get('/toyota', function () { return view('toyota');});
        Route::get('/bugatti', function () { return view('bugatti');});
        Route::get('/bmw', function () { return view('bmw');});
        Route::get('/mercedes', function () { return view('mercedes');});
        Route::get('/rolls-royce', function () { return view('rolls-royce');});

        Route::get('/apresvente', function () { return view('apresvente');});
        Route::get('/nosproduits', function () { return view('nosproduits'); });
        

        Route::get('/deconnexion', [DeconnexionController::class , 'deconnexion'])->name("deconnexion.User");

});

//  View  admin

Route::middleware(['auth.user'])->group(function () {
                
        Route::get('/Allutilisateurs', [AdminController::class , 'alluser'])->name("All.User");// tous les users
        Route::get('/Allutilisateurs/{id}', [AdminController::class , 'supprimeruser'])->name("supprimer.user"); //reset utilisateurs
        Route::get('/Allutilisateurs/{id}/block', [AdminController::class , 'bloquer_user'])->name("bloquer.user");        
        Route::get('/Allutilisateurs/{id}/deblock', [AdminController::class , 'unblock_User'])->name("débloquer.user");        

        Route::get('/Allreservations', [AdminController::class , 'allreservation'])->name("Allreservations.User");// tous les reservations
        Route::get('/Allreservations/{id}', [AdminController::class , 'supprimervoiture'])->name("supprimer.reservation"); // reset reservations


        Route::get('/Allvoitures', [AdminController::class , 'allproduit'])->name("All.voitures"); // tous les voitures
        Route::get('/Allvoitures/{id}', [AdminController::class , 'supprimerproduit'])->name("supprimer.produit");// reset produit

        Route::get('/searchp', [AdminController::class , 'searchp'])->name("search.user");

        Route::get('/Ajout-voiture', [AdminController::class , 'affichervoiture'])->name("affichervoiture.User"); //afficher une voiture
        Route::post('/ajout', [AdminController::class , 'ajout'])->name("ajoutervoiture.User");
        Route::get('/monprofil', [AdminController::class, 'infoadmin'])->name("affiche_info.Admin");
        Route::post('/ProfilAdmin', [AdminController::class, 'ProfilAdmin'])->name('update.profil');// mise a jour profil
        Route::get('/Admin-index', [AdminController::class, 'nomadmin'])->name("affiche_nom.Admin");
        Route::get('/Admin-index', [AdminController::class, 'countUsers'])->name("affiche_nombre_message.user");

     

        Route::get('/formachat', function () { return view('admin.formachat'); });

});   