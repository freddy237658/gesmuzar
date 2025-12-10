@include('header')
<!-- espaces de codage -->

<style>
    body{
      scrollbar-width:none;
    }
</style>
<div class="business-card">
        <div class="card-content">
            <div class="profile-image">
                <img src="https://www.codewithfaraz.com/favicon.ico" alt="Profile Picture">
            </div>
            
            <p><h1> Membres </h1></p>
           
            <div class="contact-info" >

                <p><strong>Nom</strong>:  <i> {{ $user-> name }}</i></p>
                <p><strong>Phone</strong>:  <i> {{ $user-> numero }}</i></p>
                <p><strong>E-Mail</strong>:  <i> {{ $user-> email }}</i></p>

           
                </div>
        </div>
    </div>








<!-- form profil -->

    <div class="contact-form">
        <h2>Modifier mon Profil</h2><br>
        
        <form action="ProfilUser" method="post">
            @csrf

            <label for="name">Nom utilisateur:</label>
            <input type="text" id="name" name="name" value="{{ Auth::user()->name }}" required >
           
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" value="{{ Auth::user()->email }}" required>
           
            <label for="password">Ancien Code Secret:</label>
            <input type="password" id="old_password" name="old_password" required>
           
            <label for="mot_de_passe">Nouveau Code Secret :</label>
            <input type="password" id="new_password" name="new_password" required>

            <label for=" confirmer_mot_de_passe">Confirmer Code Secret :</label>
            <input type="password" id="confirm_new_password" name="confirm_new_password" required >

            <input type="submit" value="Mettre à jour le profil"> 
             
        </form>
    </div>

<!-- end profil -->
</body>
</html>
