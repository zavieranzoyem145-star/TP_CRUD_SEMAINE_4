<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Inscription</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>

        body{
            background: linear-gradient(135deg,#198754,#0dcaf0);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .register-card{
            width:100%;
            max-width:450px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,.2);
        }

        .form-control{
            border-radius:10px;
        }

        .btn{
            border-radius:10px;
        }

    </style>

</head>

<body>

<div class="card register-card p-4">

    <div class="text-center mb-4">

        <i class="bi bi-person-plus-fill text-success" style="font-size:70px;"></i>

        <h2 class="mt-3">Créer un compte</h2>

    </div>

    <form id="registerForm">

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" class="form-control" id="name" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control" id="email" required>
        </div>

        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" class="form-control" id="password" required>
        </div>

        <div class="mb-3">
            <label>Confirmer le mot de passe</label>
            <input type="password" class="form-control" id="password_confirmation" required>
        </div>

        <button class="btn btn-success w-100" type="submit">
            Créer le compte
        </button>

    </form>

    <div class="text-center mt-3">
        <a href="/login">J'ai déjà un compte</a>
    </div>

</div>

<script>

$(document).ready(function(){

    $("#registerForm").submit(function(e){

        e.preventDefault();

        $.ajax({

            url:'/register',

            type:'POST',

            data:{

                _token:$('meta[name="csrf-token"]').attr('content'),

                name:$("#name").val(),

                email:$("#email").val(),

                password:$("#password").val(),

                password_confirmation:$("#password_confirmation").val()

            },

            success:function(response){

                alert(response.message);

                window.location.href=response.redirect;

            },

            error:function(xhr){

                if(xhr.responseJSON && xhr.responseJSON.errors){

                    let errors = xhr.responseJSON.errors;
                    let message = "";

                    for(let key in errors){
                        message += errors[key][0] + "\n";
                    }

                    alert(message);

                }else{

                    alert("Une erreur est survenue.");

                }

            }

        });

    });

});

</script>

</body>
</html>