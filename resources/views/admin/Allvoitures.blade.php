@include('admin.headeradmin')
<div  class="gauche">
<p style="font-size:80px;color:white !important;font-family:gabriola;">Tous les Voitures de l'application </p>

@if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
        @endif 
<table id="mytable" class="table table-bordred table-striped">
                   
                   <thead>
                            
                            <th><input type="checkbox" id="checkall" /></th>
         
                            <th>id</th>
                            <th>Marque Voiture</th>
                            <th>Nom Voiture</th>
                            <th>Prix voiture</th>
                            <th>Nombres de pièces</th>
                            <th>action</th>
         
                 </thead> 
             <tbody>
             @foreach ($produit as $item)
               
               <tr>
         
               <td><input type="checkbox" class="checkthis"/></td>
         
                    <td>{{$item->id}}</td>
                    <td>{{$item->marquevoiture}}</td>
                    <td>{{$item->nomvoiture}}</td>
                    <td>{{$item->prixvoiture}}</td>
                    <td>{{$item->pieces}}</td>

                    <td>

                        <p data-placement="top" data-toggle="tooltip" title="Delete">
                        <button class="btn btn-danger btn-sm" data-title="Delete" data-toggle="modal" data-target="#delete" 
                                onclick="return confirm('Voulez-vous vraiment supprimer cette voiture ?')" ><a href="/Allvoitures/{{ $item->id }}" style="color:white;">Supprimer</a>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6l-2 14H7L5 6"></path>
                        <path d="M10 11v6"></path>
                        <path d="M14 11v6"></path>
                        <path d="M1 6h22"></path>
                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                            </button></p>

                    </td>
                    
             </tr>
           @endforeach    
</table>         
           
</div> 
     <style>
      .gauche  {
            position: absolute;
            background-color:transparent;
            top:100px;
            left: 250px;
            height: 400px;
            width:1000px;    
                }
               
     </style>   

