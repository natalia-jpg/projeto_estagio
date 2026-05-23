<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 400px;">

        <div class="text-center mb-3">
            <img src="logo.png" alt="Logo" style="width: 150px;">
        </div>

        <form action="autenticar.php" method="POST">
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Senha</label>
            <input type="password" name="senha" class="form-control" required>
          </div>

         <button type="submit" 
                class="btn w-100"
                style="
                    background-color: #beaa89ff;
                    color: white;
                    font-weight: bold;
                    border-radius: 6px;
                ">
                Entrar
            </button>

            <p class="mt-3 text-center">
                Não possui cadastro? Contate um administrador
            </p>

        </form>
    </div>
</div>

</body>
</html>
