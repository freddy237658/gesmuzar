@include('header')

<link rel="stylesheet"href="{{asset('css/index.css') }}">

<style>
    body{
      scrollbar-width:none;
    }
</style>

    <p style=" margin-left:50px;">Bienvenue , {{ auth()->user()->name }} <br> sur votre tableau de bord </p>

    <div class="gauche">
       <h1>Réserver des maintenants</h1>

       <form action="/storeV" method="post">
       @csrf
            <nav class="nav1">
                 <input type="text" name="name" id="name" placeholder="votre nom" required>
                 <input type="text" name="age" id="age" placeholder="votre age" required>
            </nav>
            <nav class="nav2">
                 <input type="text" name="marque" id="marque" placeholder="marque" required>
                 <input type="text" name="nomvoiture" id="nom_v" placeholder="nom de la voiture" required>
            </nav>
            <nav class="nav3">
                 <input type="number" name="prix" id="prix" placeholder="estimation du prix" required >
                 <select name="statut" id="statut">
                    <opgroup value="default">statut</opgroup>
                    <option value="location">location</option>
                    <option value="vente">vente</option>
                 </select>
            </nav>
            <nav class="nav4">
                 <input type="submit" value="Valider" >
                 <input type="reset" class="reset" value="Renitialiser">
            </nav>
       </form>

    </div>

    <div class="calendar" style="margin-bottom:50px; margin-left:100px;">
        <div class="calendar-header">
            <button id="prevMonth">Précédent</button>
            <h2 id="monthYear"></h2>
            <button id="nextMonth">Suivant</button>
        </div>
        <div class="calendar-days" id="calendarDays">
            <!-- Les jours seront générés ici -->
        </div>
    </div>
    <!-- message a l'administrateur du site -->
     
       <div id="message"  style="display:none;">
          <div class="texte">
            @csrf
            <h2>laisser un méssage a l'administrateur</h2>

                  <textarea name="message" id="texte1" type="text"></textarea>
                 
               <nav>
                    <button id="envoie" onclick="fermer()" type="submit" style="background-color:green;">envoyer</button>
                    <button id="effacer" type="reset" style="background-color:red;">supprimer</button>
               </nav>  

          </div> 
           
          

          <div class="reponse" style="display:none;">
            <h2>réponse de l'administrateur</h2>

                   <textarea name="" id="texte2"></textarea>
                   <button type="reset" class="effacer">Efface</button>
                   
          </div>
       
    </div>

    <nav class="message" id="boutg">
        <p>Laisser message a l'admin</p>
        <img src="{{asset('img/logo/bif.webp')}}" id="imgep" onclick="ouvrir()">
    </nav>

    <style>  
     
       .reponse .effacer{
        position:absolute;
        right:50px;
        width: 100px;
        height: 40px;
        background:red;
        border-radius:5px;
        bottom:16px;
        border:none;
        color:#fff;
       background-color:green;
       }
    </style>

<script>
        const bouton=document.getElementById('imagep');
        const messag=document.getElementById('message');
        const boutg=document.getElementById('boutg');
        const envoyer=document.getElementById('envoie');

        function ouvrir(){
            boutg.style.display='none';
            messag.style.display='block';
        }

        function fermer(){
            boutg.style.display='block';
            messag.style.display='none';
        }
        
</script>

    <script>
     
        const monthNames = ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"];
        const dayNames = ["Dim", "Lun", "Mar", "Mer", "Jeu", "Ven", "Sam"];
        let currentDate = new Date();

        function renderCalendar(date) {
            const monthYear = document.getElementById('monthYear');
            const calendarDays = document.getElementById('calendarDays');
            calendarDays.innerHTML = '';

            const year = date.getFullYear();
            const month = date.getMonth();

            monthYear.textContent = `${monthNames[month]} ${year}`;

            // Ajouter les noms des jours
            dayNames.forEach(day => {
                const dayElement = document.createElement('div');
                dayElement.classList.add('day-name');
                dayElement.textContent = day;
                calendarDays.appendChild(dayElement);
            });

            // Premier jour du mois
            const firstDay = new Date(year, month, 1).getDay();
            // Dernier jour du mois
            const lastDate = new Date(year, month + 1, 0).getDate();

            // Ajouter des cases vides pour les jours avant le début du mois
            for (let i = 0; i < firstDay; i++) {
                const emptyCell = document.createElement('div');
                calendarDays.appendChild(emptyCell);
            }

            // Ajouter les jours du mois
            for (let i = 1; i <= lastDate; i++) {
                const dayCell = document.createElement('div');
                dayCell.textContent = i;
                calendarDays.appendChild(dayCell);
            }
        }

        document.getElementById('prevMonth').addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar(currentDate);
        });

        document.getElementById('nextMonth').addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar(currentDate);
        });

        renderCalendar(currentDate);
    </script>

