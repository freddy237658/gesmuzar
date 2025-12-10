@include('admin.headeradmin')
<link rel="stylesheet"href="{{asset('css/index.css') }}">
<p>Bienvenue , {{ auth()->user()->name }} <br> sur votre tableau de bord </p>

    
<p class="bottom"><u>Statistique de l'application</u></p> 

<div  class="gauche">
                      

        <div id="block">Utilisateur <br> Connecter <br><br>
                {{ $userCount }}
        </div>

        <div id="block">Compte <br> Crée <br><br>
                {{ $userCount }}
        </div>

        <div id="block">Total <br> Reservations <br><br>
                 {{ $voitureCount }}
        </div>
 
</div>
<div class="calendar">
        <div class="calendar-header">
            <button id="prevMonth">Précédent</button>
            <h2 id="monthYear"></h2>
            <button id="nextMonth">Suivant</button>
        </div>
        <div class="calendar-days" id="calendarDays">
            <!-- Les jours seront générés ici -->
        </div>
    </div>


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

<div class="message">
          <div class="texte">
            <h2>laisser un méssage à l'utilisateur</h2>
        
                  <textarea name="message" id="texte1"></textarea>
                  <button id="envoie"  type="submit" style="position:absolute;right:860px; border-radius:5px; height:40px; width:100px; background:blue; border:none; color:#fff; margin-top:78px; margin-right:150px;">envoyer</button>
                  <button id="effacer"  type="reset" style="position:absolute;right:750px; border-radius:5px; height:40px; width:100px; background:red; border:none; color:#fff; margin-top:78px;  margin-right:150px;">supprimer</button>
          </div>

          <div class="reponse">
            <h2>Requetes de l'utilisateur</h2>
                   <textarea name="message" id="texte2">
                        {{ $messageUser }}
                   </textarea>
                   <button type="reset" class="effacer" style="margin-right:150px;">Efface</button>
          </div>
          

    </div>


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
      .gauche  {
            position: absolute;
            background-color:transparent;
            top:290px;
            left: 250px;
            height: 400px;
            width:1000px;    
                }
                body{
      scrollbar-width:none;
    }
            p{
                font-family:gabriola;
                font-size:50px;
            } 
            #block{
                display:inline-block;
                margin:5%;
                color:whitesmoke;
                font-size:20px;
                position: relative;
                top:60px;

            }
            .bottom{
               position: absolute;
               top:300px;
               font-size:40px;
               margin-left:88px;
            }
     </style>   