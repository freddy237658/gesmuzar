@include('admin.headeradmin')
<link rel="stylesheet"href="{{asset('css/achat.css') }}" >
<style>
      .gauche  {
            position: absolute;
            background-color:transparent;
            top:90px;
            left: 440px;
            height: 400px;
            width:1000px;    
                }
                p{
                text-align:center;
                }
             #form{
                   width: 700px; 
                }
               
     </style>   
<div  class="gauche">
<p style="font-size:80px;color:white !important;font-family:gabriola;text-align:center;margin-right:280px"> Formulaire d'ajout de voiture </p>
    <div class="form-container" style="width:100%;">
        <h1>Ajouter une Voiture</h1>
        <form action="/ajout" method="post">
          @csrf
            <div class="form-group">
                <label for="car-model">Marque Voiture</label>
                <input type="text" id="marquevoiture" name="marquevoiture" required>
            </div>
            <div class="form-group">
                <label for="car-model">Nom Voiture</label>
                <input type="text" id="nomvoiture" name="nomvoiture"  required>
            </div>
            <div class="form-group">
                <label for="car-model">Prix voiture (Fcfa) </label>
                <input type="number" id="prixvoiture" name="prixvoiture"  required>
            </div>
            <div class="form-group">
                <label for="preferred-color"> Nombres de Pièces</label>
                <input type="text" id="pieces" name="pieces"  required>
            </div>
                       
            <button type="submit" class="submit-button">Ajouter</button>
           
        </form>
    </div>
</div>