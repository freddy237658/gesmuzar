<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title></title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet"href="{{asset('css/achat.css') }}" >

    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset('css/bootstrap.icons.css')}}">
  <link rel="stylesheet" href="{{asset('css/w3.css') }}">
  <link rel="stylesheet" href="{{asset('css/main.css') }}">
  <link rel="stylesheet" href="{{asset('css/style1.css')}}">
  <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body>


<section class="product" id="product">

    <h1 class="heading">Nos  <span>produits MASERATI</span></h1>

    <div class="box-container">

        <div class="box" date_id="1">
            <span class="discount">-33%</span>
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="{{ asset('img/maserati/maserati-mc20-104-1599596763.jpeg') }}" width="300" alt="">
            <h3 id="voiture">maserati-levante</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              
            </div>
            <div class="price"  id="prix"> 3000500fcfa  </div>
            <div class="quantity">
                <span>pièces: </span>
                <input type="number" min="1" max="1000" id="piece" value="1">
                <span> /NBRE </span>
            </div>
           <button  onclick="document.getElementById('id01').style.display='block'" type="button" class="btn">Acheter</a></button>
        </div>                                                                                                              

        <div class="box">
            <span class="discount">-45%</span>
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="{{ asset('img/maserati/mc20-grigio-mistero-e1601108263956.png') }}" width="300" alt="">
            <h3>maserati-ghilbli</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="price"> 400000fcfa <span> 5000000fcfa </span> </div>
            <div class="quantity">
                <span>pièces: </span>
                <input type="number" min="1" max="1000" value="1">
                <span> /NBRE </span>
            </div>
            <button  onclick="document.getElementById('id01').style.display='block'" type="button" class="btn">Acheter</a></button>
        </div>

        <div class="box">
            <span class="discount">-52%</span>
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="{{ asset('img/maserati/maserati-grancabrio-v8-4-7-440ch-145307033.jpg') }}" width="300" alt="">
            <h3>maserati-plann-to</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="price"> 400000fcfa <span> 5000000fcfa </span> </div>
            <div class="quantity">
                <span>pièces: </span>
                <input type="number" min="1" max="1000" value="1">
                <span> /NBRE </span>
            </div>
            <button  onclick="document.getElementById('id01').style.display='block'" type="button" class="btn">Acheter</a></button>
        </div>

        <div class="box">
            <span class="discount">-13%</span>
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="{{ asset('img/maserati/Maserati-Levante-Loder1899-Tuning-7.jpg') }}" width="300" alt="">
            <h3>maserati-grancabrio</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="price"> 8000000fcfa <span> 9000000fcfa </span> </div>
            <div class="quantity">
                <span>pièces: </span>
                <input type="number" min="1" max="1000" value="1">
                <span> /NBRE </span>
            </div>
            <button  onclick="document.getElementById('id01').style.display='block'" type="button" class="btn">Acheter</a></button>
        </div>

        <div class="box">
            <span class="discount">-20%</span>
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="{{ asset('img/maserati/mc20-rosso-vincente-e1601108196853.png') }}" width="300" alt="">
            <h3>maserati-mc20_infinit-blue</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="price"> 9000800fcfa <span> 10000000fcfa </span> </div>
            <div class="quantity">
                <span>pièces: </span>
                <input type="number" min="1" max="1000" value="1">
                <span> /NBRE </span>
            </div>
            <button  onclick="document.getElementById('id01').style.display='block'" type="button" class="btn">Acheter</a></button>
        </div>

        <div class="box">
            <span class="discount">-29%</span>
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="{{ asset('img/maserati/maserati-ghibli-levante-quattroporte-mc-edition-202284646-1643807603_5.webp') }}" width="300" alt="">
            <h3>maserati-mc20-104</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="price"> 7000000fcfa <span> 9000000fcfa </span> </div>
            <div class="quantity">
                <span>pièces: </span>
                <input type="number" min="1" max="1000" value="1">
                <span> /NBRE </span>
            </div>
            <button  onclick="document.getElementById('id01').style.display='block'" type="button" class="btn" onclick="recuperation()">Acheter</a></button>
        </div>


        <div class="box">
            <span class="discount">-55%</span>
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="{{ asset('img/maserati/2024-maserati-granturismo-trofeo-106-6620070b3aa49.jpg') }}" width="300" alt="">
            <h3>maserati-grigio</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="price"> 1100000fcfa <span> 12000000fcfa </span> </div>
            <div class="quantity">
                <span>pièces: </span>
                <input type="number" min="1" max="1000" value="1">
                <span> /NBRE </span>
            </div>
            <button  onclick="document.getElementById('id01').style.display='block'" type="button" class="btn">Acheter</button>
        </div>

        <div class="box">
            <span class="discount">-30%</span>
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="{{ asset('img/maserati/2024-maserati-grancabrio-folgore-118-667af1e0df952.jpg') }}" width="300" alt="">
            <h3>maserati-loder-1899</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="price"> 6000000fcfa <span> 7000000fcfa </span> </div>
            <div class="quantity">
                <span>pièces: </span>
                <input type="number" min="1" max="1000" value="1">
                <span> /NBRE </span>
            </div>
            <button  onclick="document.getElementById('id01').style.display='block'" type="button" class="btn">Acheter</a></button>
        </div>

        <div class="box">
            <span class="discount">-40%</span>
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="{{ asset('img/maserati/1200-L-maserati-la-fin-du-levante-imminente.jpg') }}" width="300" alt="">
            <h3>maserati-rosso-vicente</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="price"> 400000fcfa <span> 5000000fcfa </span> </div>
            <div class="quantity">
                <span>pièces: </span>
                <input type="number" min="1" max="1000" value="1">
                <span> /NBRE </span>
            </div>
            <button  onclick="document.getElementById('id01').style.display='block'" type="button" class="btn">Acheter</a></button>
        </div>
    </div>
</section>


<div id="id01" class="w3-modal">

<span onclick="document.getElementById('id01').style.display='none'" class="w3-closebtn w3-hover-red w3-container w3-padding-16 w3-display-topright">×</span>
<div class="w3-modal-content w3-card-8 w3-animate-zoom" style="max-width:600px">

  <div class="w3-container">
    <div class="w3-section">

        <div class="form-container">
        <h1>Fomulaire d'achat </h1>
        <form>
            <div class="form-group">
                <label for="full-name">Nom</label>
                <input type="text" id="full-name" name="full-name" placeholder="Entrer le nom de l'utilisateur" required>
            </div>
            <div class="form-group">
                <label for="contact-info">Age</label>
                <input type="number" id="contact-info" name="contact-info" placeholder="Entrer l'age du l'utilisateur" required>
            </div>
      
            <div class="form-group">
                <label for="car-model">Nom Voiture</label>
                <input type="text" id="inputvoiture" name="name-model"  required>
            </div>
            <div class="form-group">
                <label for="car-model">nombre de piece</label>
                <input type="number" id="inputpiece" name="name-model"  required>
            </div>
            <div class="form-group">
                <label for="preferred-color">Prix(en fcfa)</label>
                <input type="text" id="inputprix" name="preferred-color"  required>
            </div>

            <div class="but">
                
                <button onclick="recuperation()" class="remplir">Remplir</button>
                <button type="submit" class="envoyer"><a href="/apresvente">Envoyer</a></button>
            </div>
            
           
        </form>

       
    </div>
    </div>
  </div>

  <div class="w3-container w3-border-top w3-padding-16 w3-light-grey">
    <button onclick="document.getElementById('id01').style.display='none'" type="button" class="w3-btn w3-red">Quitter</button>
  </div>

<script  src="{{asset('js/script.js')}}"></script>
  <script  src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
  <script  src="{{asset('js/bootstrap.bundle.min.js.map')}}"></script>

 <script>


    document.querySelectorAll('.dropdown-toggle').forEach(function(toggle) {
    toggle.addEventListener('click', function(e) {
    e.preventDefault();
    const dropdownMenu = this.nextElementSibling;
    dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
  });
});

</script>

<script>
  
function recuperation(){

let voiture=document.getElementById("voiture").textContent;
let prix=document.getElementById("prix").textContent;
let piece=document.getElementById("piece").value;


document.getElementById("inputvoiture").value = voiture;
document.getElementById("inputprix").value = prix;
document.getElementById("inputpiece").value = piece;

}
</script>

  <script>
    $(document).ready(function(){
    $("#mytable #checkall").click(function () {
            if ($("#mytable #checkall").is(':checked')) {
                $("#mytable input[type=checkbox]").each(function () {
                    $(this).prop("checked", true);
                });
    
            } else {
                $("#mytable input[type=checkbox]").each(function () {
                    $(this).prop("checked", false);
                });
            }
        });
        
        $("[data-toggle=tooltip]").tooltip();
    });
  </script>






<style>
:root{
  --green:#27ae60;
  --black:#2c2c54;
}

*{
  font-family: 'Nunito', sans-serif;
  margin:0; padding:0;
  box-sizing: border-box;
  outline: none; border:none;
  text-decoration: none;
  text-transform: capitalize;
  transition: all .2s linear;
}


*::selection{
  background:var(--green);
  color:#fff;
}

html{
  font-size: 62.5%;
  overflow-x: hidden;
  scroll-padding-top: 6.5rem;
  scroll-behavior: smooth;
}

section{
  padding:2rem 9%;
}

.btn{
  display: inline-block;
  margin-top: 1rem;
  background:var(--green);
  color:#fff;
  padding:.8rem 3rem;
  font-size: 1.7rem;
  text-align: center;
  cursor: pointer;
}

.btn:hover{
  background:var(--black);
  transform: scale(1.02);
}

.heading{
  text-align: center;
  color:var(--black);
  text-transform: uppercase;
  padding:1rem;
  font-size: 3.5rem;
  padding-bottom: 2rem;
}

.heading span{
  color:var(--green);
  text-transform: uppercase;
}

.header-1{
  background:#eee;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding:2rem 9%;
}

.logo{
  color:var(--black);
  font-weight: bolder;
  font-size: 3rem;
}

.logo i{
  padding-right: .5rem;
  color:var(--green);
}

.header-1 .search-box-container{
  display: flex;
  height:5rem;
}
.header-1  h1{
    position: absolute;
    left: 200px;
    font-family: 'Nunito', sans-serif;
    color:var(--black);
}

.header-1 .search-box-container #search-box{
  height: 100%;
  width:100%;
  padding:1rem;
  font-size: 2rem;
  color:#333;
  border:.1rem solid rgba(0,0,0,.3);
  text-transform: none;
}

.header-1 .search-box-container label{
  height: 100%;
  width:8rem;
  font-size: 2.5rem;
  line-height: 5rem;
  color:#fff;
  background:var(--green);
  text-align: center;
  cursor: pointer;
}

.header-1 .search-box-container label:hover{
  background:var(--black);
}

.header-2{
  background:#fff;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding:2rem 9%;
  box-shadow: 0 .5rem 1rem rgba(0,0,0,.1);
  position: relative;
}

.header-2.active{
  position: fixed;
  top:0; left: 0; right:0;
  z-index: 10000;
}

.header-2 .navbar a{
  padding:.5rem 1.5rem;
  font-size: 2rem;
  border-radius: .5rem;
  color:var(--black);
}

.header-2 .navbar a:hover{
  background:var(--green);
  color:#fff;
}

.header-2 .icons a{
  font-size: 2.5rem;
  color:var(--black);
  padding-left: 1rem;
}

.header-2 .icons a:hover{
  color:var(--green);
}

#menu-bar{
  font-size: 3rem;
  border-radius: .5rem;
  border:.1rem solid var(--black);
  padding:.8rem 1.5rem;
  color:var(--black);
  cursor: pointer;
  display: none;
}

.product .box-container{
  display: flex;
  flex-wrap: wrap;
  gap:1.5rem;
}

.product .box-container .box{
  flex:1 1 30rem;
  text-align: center;
  padding:2rem;
  border:.1rem solid rgba(0,0,0,.3);
  border-radius: .5rem;
  overflow: hidden;
  position: relative;
}

.product .box-container .box img{
  height: 20rem;
}

.product .box-container .box .discount{
  position: absolute;
  top:1rem; left: 1rem;
  background:rgba(0,255,0,.1);
  color:var(--green);
  padding:.7rem 1rem;
  font-size: 2rem;
}

.product .box-container .box .icons{
  position: absolute;
  top:.5rem; right:-6rem;
}

.product .box-container .box:hover .icons{
  right:1rem;
}

.product .box-container .box .icons a{
  display: block;
  height:4.5rem;
  width:4.5rem;
  line-height: 4.5rem;
  font-size: 1.7rem;
  color:var(--black);
  background:rgba(0,0,0,.05);
  border-radius: 50%;
  margin-top: .7rem;
}

.product .box-container .box .icons a:hover{
  background:var(--green);
  color:#fff;
}

.product .box-container .box h3{
  color:var(--black);
  font-size: 2.5rem;
}
.product .box-container .box:hover{
    transform: scale(1.003);
}

.product .box-container .box .stars i{
  padding:1rem .1rem;
  font-size: 1.7rem;
  color:gold;
}

.product .box-container .box .price{
  font-size: 2rem;
  color:#333;
  padding:.5rem 0;
}

.product .box-container .box .price span{
  font-size: 1.5rem;
  color:#999;
  text-decoration: line-through;
}

.product .box-container .box .quantity{
  display: flex;
  align-items: center;
  justify-content: center;
  padding-top: 1rem;
  padding-bottom: .5rem;
}

.product .box-container .box .quantity span{
  padding:0 .7rem;
  font-size: 1.7rem;
}

.product .box-container .box .quantity input{
  border:.1rem solid rgba(0,0,0,.3);
  font-size: 1.5rem;
  font-weight: bolder;
  color:var(--black);
  padding:.5rem;
  background:rgba(0,0,0,.05);
}

.product .box-container .box .btn{
  display: block;
  width: 100%;
  color:#fff;
  background-color:green;
}
.product .box-container .box .btn:hover{
  background-color:black;
}



.newsletter{
  background:url(../images/newsletter-bg.jpg) no-repeat;
  background-size: cover;
  background-position: center;
  text-align: center;
  padding:5rem 2rem;
}

.newsletter h3{
  font-size: 3rem;
  color:var(--black);
}

.newsletter form{
  max-width: 55rem;
  display: flex;
  align-items: center;
  margin:1rem auto;
  padding:1.5rem;
  background:rgba(0,0,0,.1);
}

.newsletter form .box{
  width:100%;
  padding:.7rem 1.5rem;
  font-size: 1.7rem;
  color:#333;
  text-transform: none;
}

.newsletter form .btn{
  margin-top: 0;
}

.footer .box-container{
  display: flex;
  gap:1.5rem;
  flex-wrap: wrap;
}

.footer .box-container .box{
  padding:1rem 0;
  flex:1 1 25rem;
}

.footer .box-container .box .share a{
  padding:0;
  height:4rem;
  width:4rem;
  line-height: 4rem;
  text-align: center;
}

.footer .box-container .box h3{
  font-size: 2.5rem;
  color:var(--black);
}

.footer .box-container .box p{
  font-size: 1.3rem;
  color:#666;
  padding:.7rem 0;
}

.footer .box-container .box .links{
  padding:1rem 0;
}

.footer .box-container .box .links a{
  display: block;
  padding:.5rem 0;
  font-size: 1.7rem;
  color:#333;
}

.footer .box-container .box .links a:hover{
  text-decoration: underline;
  color:var(--green);
}

.footer .credit{
  padding:2.5rem 1rem;
  border-top: .1rem solid rgba(0,0,0,.1);
  margin-top: 1rem;
  text-align: center;
  font-size: 2rem;
}

.footer .credit span{
  color:var(--green);
}



/* media queries  */

@media(max-width:1200px){

  html{
    font-size: 55%;
  }

}

@media(max-width:991px){

  .header-1,
  .header-2{
    padding:2rem;
  }

  section{
    padding:2rem;
  }

}

@media(max-width:768px){

  #menu-bar{
    display: initial;
  }

  .header-2 .navbar{
    position: absolute;
    top:100%; left: 0; right:0;
    background:var(--black);
    padding:1rem 2rem;
    display: none;
  }

  .header-2 .navbar.active{
    display: initial;
  }

  .header-2 .navbar a{
    font-size: 2.5rem;
    display: block;
    text-align: center;
    background:#fff;
    padding:1rem;
    margin:1.5rem 0;
  }

  .home .content{
    text-align: center;
  }

  .home .content h3{
    font-size: 4rem;
  }

  .deal{
    background-position: left;
  }

  .deal .content{
    max-width: 100%;
    text-align: center;
  }

  .deal .content .count-down{
    justify-content: center;
  }

  .contact form .inputBox input{
    width:100%;
  }

  .newsletter h3{
    font-size: 2.2rem;
  }

}

@media(max-width:450px){

  html{
    font-size: 50%;
  }

  .heading{
    font-size: 3rem;
  }

  .header-1{
    flex-flow: column;
  }

  .header-1 .search-box-container{
    width:100%;
    margin-top: 2rem;
  }

  .logo{
    font-size: 4rem;
  }

  .deal .content .count-down .box h3{
    font-size: 4rem;
  }

  .deal .content .count-down .box span{
    font-size: 1.5rem;
  }

}


  </style>
    
</body>
</html>