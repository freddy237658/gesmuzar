@include('header')

<link rel="stylesheet"href="{{asset('css/facture.css') }}">

<div class="gauche">
   <h1>Facture Vente</h1>

   <nav>
       <p class="p1"><b>Vendeur:</b> FRED-MUZAR <br> pk 14 original <br> 1200 village</p><br>
       <p class="p2"><b>Acheteur: {{ auth()->user()->name }} </b></p>
   </nav>
   @foreach ($voiture as $item )
   <div class="div1">
        <nav>
            <h4>Date de facturation</h4>
            <p><td>{{ $item-> created_at}}</td></p>
        </nav>
        <nav>
            <h4>Numero de facture</h4>
            <p><td>{{ $item-> id}}</td></p>
        </nav>
        
        <nav>
            <h4>Echéance</h4>
            <p>f</p>
        </nav>
        <nav>
            <h4>Paiement</h4>
            <p>f</p>
        </nav>
        <nav>
            <h4>Reference</h4>
            <p>f</p>
        </nav>
   </div>

<table class="w3-table w3-striped w3-bordered w3-card-4" id="tablefacture">
  <thead>
    <tr class="w3-blue">
        <th>Nom</th>
        <th>age</th>
        <th>Nom Voiture</th>
        <th>Prix</th>
        <th>Méthode - Payement </th>
    </tr>
  </thead>
  
  <tr>
        <td>{{ $item-> name}}</td>
        <td>{{ $item-> age }}</td>
        <td>{{ $item-> nomvoiture }}</td>
        <td>{{ $item-> prix }}</td>
       
   </tr> 
   @endforeach
   
</table>



<div class="div2">
        <nav>
            <h5>Lieu du Rendez-vous</h5>
            FRED-MUZAR
        </nav>
        <nav>
            <h5>Signature Client</h5>
            {{ auth()->user()->name }}
        </nav>
        <nav>
            <h5>Signature Direction</h5>

              FRED-MUZAR
        </nav>
        
   </div>


   <input type="button" value="Télécharger ma Facture" class="bouton">

   
</div>