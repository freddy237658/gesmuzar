<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\message;
use Illuminate\Support\Facades\Validator;

class messageController extends Controller
{
    public function index_message()
    {
        return view('index');
    }

    public function store_message(Request $request)
    {

        // Validation des données
        $validator = Validator::make($request->all(), [
            'message' => 'required|string',
        ]);
  
        // Vérifiez si la validation a échoué
        if ($validator->fails()) {
            return redirect('/404');
        }
               
        // Création d'une nouvelle personne
        $message = new Message();

        $message->message = $request->input('message');
    
        $message->save();

        return redirect('/index')->with('success', 'Message envoyer avec success');
    }




   

}
