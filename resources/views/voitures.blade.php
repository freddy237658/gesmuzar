<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet"href="{{ asset('css/voitures.css') }}" >
</head>
<body>
     <section class="product" id="product">

    <div class="box-container">

        <div class="box">
            <span class="discount">-10%</span>
            <img src="{{ asset('img/maserati/mc20-nero-enigma-e1601108240742.png') }}" width="500" height="70" alt="">
            <h3 id="marque" >MASERATI</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <a href="/maserati" class="btn" onclick="enregistrement()">Voir Plus</a>
        </div>

        <div class="box">
            <span class="discount">-10%</span>
            <img src="{{ asset('img/rolls-royce/mc20-nero-enigma-e1601108240742.png') }}"  width="300" height="70" alt="">
            <h3>HONDA</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
     
            <a href="/rolls-royce" class="btn">Voir Plus</a>
        </div>

        <div class="box"> 
            <span class="discount">-10%</span>
            <img src="{{ asset('img/mercedes/GLC.jpg') }}" alt="">
            <h3>MERCEDES</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
           
            </div>
      
            <a href="/mercedes" class="btn">Voir Plus</a>
        </div>

        <div class="box">
            <span class="discount">-30%</span>
            <img src="{{ asset('img/toyota/Toyota-Yaris-2020-Large.webp') }}" alt="">
            <h3>TOYOTA</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <a href="/toyota" class="btn">Voir Plus</a>
        </div>

        <div class="box">
            <span class="discount">-10%</span>
            <img src="{{ asset('img/bugatti/2023-bugatti-chiron_super_sport-golden_era-0.jpg') }}" width="300"  alt="">
            <h3>BUGATTI</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
       
            <a href="/bugatti" class="btn">Voir Plus</a>
        </div>

        <div class="box">
            <span class="discount">-29%</span>
            <img src="{{ asset('img/bmw/bmw cave.jpg') }}" alt="">
            <h3>BMW</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <a href="/bmw" class="btn">Voir Plus</a>
        </div>

</section>

<script>
    /*
        let menu = document.querySelector('#menu-bar');
let navbar = document.querySelector('.navbar');
let header = document.querySelector('.header-2');

menu.addEventListener('click', () =>{
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
});

window.onscroll = () =>{
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');

    if(window.scrollY > 150){
        header.classList.add('active');
    }else{
        header.classList.remove('active');
    }

}


setInterval(function(){
    CountDown();
},1000)
*/

               function enregistrement(){
                
                let marque=document.getElementById("marque").value;
            
                localStorage.setItem("marque",marque);
               

               }
    </script>
    
</body>
</html>