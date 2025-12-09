<?php
$redirectUrl = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Mercado Modesto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="ml_style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-fluid ml-top-bar">
        <div class="container">
             <a class="navbar-brand" href="index.php">
                <span style="color:#000;">🛒 Mercado</span> <span style="color:#000; font-weight:lighter;">Modesto</span>
            </a>
        </div>
    </div>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-lg ml-card" style="width: 100%; max-width: 400px;">
            <div class="card-body p-5">
                <h2 class="card-title text-center mb-4">Acesse sua Conta</h2>
                <div id="alertContainer"></div>

                <form id="loginForm">
                    <div class="mb-3">
                        <label for="emailInput" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="emailInput" required value="teste@teste.com">
                    </div>
                    <div class="mb-3">
                        <label for="passwordInput" class="form-label">Senha</label>
                        <input type="password" class="form-control" id="passwordInput" required value="123456">
                    </div>
                    <button type="submit" class="btn btn-ml-primary w-100 mt-3">Entrar</button>
                    <small class="text-center d-block mt-3 text-muted">Use teste@teste.com e 123456</small>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const redirectUrl = decodeURIComponent("<?php echo $redirectUrl; ?>");

        $(document).ready(function() {
            if (localStorage.getItem('userEmail')) {
                window.location.href = redirectUrl;
                return;
            }

            $('#loginForm').submit(function(e) {
                e.preventDefault();
                const email = $('#emailInput').val();
                const password = $('#passwordInput').val();
                const alertContainer = $('#alertContainer');
                alertContainer.empty();

                // Lógica de autenticação
                if (email === 'teste@teste.com' && password === '123456') {
                    localStorage.setItem('userEmail', email);
                    alertContainer.html('<div class="alert alert-success">Login realizado com sucesso! Redirecionando...</div>');
                    
                    setTimeout(() => {
                        window.location.href = redirectUrl;
                    }, 1000);

                } else {
                    alertContainer.html('<div class="alert alert-danger">Erro: E-mail e/ou senha incorretos.</div>');
                }
            });
        });
    </script>
</body>
</html>