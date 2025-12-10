<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\user;
use App\Models\voiture;
use App\Models\produit;
use App\Models\message;
use Illuminate\Support\Facades\Validator;
use illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    public function alluser()
    {
        $user = User::all();
        return view('admin.Allutilisateurs', compact('user'));
    }
    
    public function countUsers(){

        $userCount = User::count();
        $voitureCount = Voiture::count();
        $messageUser = Message::pluck('id','message');
        return view('admin.Admin-index',compact('userCount','voitureCount','messageUser'));
    }

       
       

    public function allreservation()
    {
        $voiture = Voiture::all();
        return view('admin.Allreservations', compact('voiture')); //affiche tous les reservations
    } 

    public function  allproduit ()
    {
        $produit = Produit::all();
        return view('admin.Allvoitures', compact('produit')); // affiche tous les produits
    } 

    public function affichervoiture()
    {
        return view('admin.Ajout-voiture');
    }
    
    public function infoadmin()
    {
        $user = Auth::user();
        return view('admin.monprofil', compact('user'));

    }

    public function nomadmin(){

        $user =Auth::user();
        return view('admin.Admin-index', compact('user'));
        
  }
        
    public function supprimerproduit($id){

        $produit = Produit::find($id);
        $produit->delete();

        return redirect('/Allvoitures')->with('success', 'Voiture supprimé');
    }

    public function supprimervoiture($id){

        $voiture = Voiture::find($id);
        $voiture->delete();

        return redirect('/Allreservations')->with('success', 'reservations supprimé');
    }

    public function supprimeruser($id){

        $user = User::find($id);
        $user->delete();

        return redirect('/Allutilisateurs')->with('success', 'Utilisateur supprimé');
    }

    public function bloquer_user($id) {

        $user = User::find($id);
        $user->is_blocked = true;
        $user->save();

        return redirect('/Allutilisateurs')->with('success', 'Utilisateur bloquer');
    }

    public function unblock_User($id)
    {
        // Trouver l'utilisateur
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        // Vérifier s'il est déjà débloqué
        if (!$user->is_blocked) {
            return redirect('/Allutilisateurs')->with("success', L'utilisateur est déjà débloqué");
        }

        // Débloquer l'utilisateur
        $user->is_blocked = false;
        $user->save();

        return redirect('/Allutilisateurs')->with('success', 'Utilisateur Debloquer avec success');
    }

    public function ajout (Request $request)
    {
        // Validation des données
        $validator = Validator::make($request->all(), [
            'marquevoiture' => 'required|max:255',
            'nomvoiture' => 'required|string',
            'prixvoiture'=>'required|numeric',
            'pieces' => 'required|numeric',
            
        ]);

        // Vérifiez si la validation a échoué
        if ($validator->fails()) {
            return redirect()->with('errors',' Bien saisir les informations');
        }

        // Création d'une nouvelle personne
        $produit = new  Produit();

        $produit->marquevoiture = $request->input('marquevoiture');
        $produit->nomvoiture = $request->input('nomvoiture');
        $produit->prixvoiture = $request->input('prixvoiture');
        $produit->pieces = $request->input('pieces');
        

        $produit->save();

        
        return redirect('/Allvoitures')->with('success', 'Voiture ajouter avec success');

    }

    public function ProfilAdmin (Request $request){

        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'old_password'=>'required',
            'new_password'=>'required',
    ]);
    
    $user = User::find(Auth::user()->id);

        $checkpassword =Hash::check($request->input('old_password'), Auth::user()->password);
        
        if($checkpassword == false){
            return redirect()->back()->with('Error' ,'Mot De Passe incorrect');
        }
        
        if( $request->input('new_password') != $request->input('confirm_new_password'))
            return redirect()->back()->with('Error' ,'  Les mots De passe ne coincident pas');
            
        $user->password = Hash::make($request->input('new_password'));
        
            $user->name = $request->input('name');
            $user->email = $request->input('email');

        $user->update();

        return redirect('/Admin-index');
      }
      
    public function searchp(Request $request)
    {
        $search = $request->input('search'); // Récupère l'entrée utilisateur

        // Vérifie si un terme de recherche est fourni
        if ($search) {
            $user = User::where('name', 'like', "%$search%")->get();
        } else {
            $user = User::all(); // Retourne tous les utilisateurs si aucune recherche
        }

        return view('admin.Allutilisateurs', compact('user'));
    }
       
}
