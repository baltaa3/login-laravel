<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario - Sistema de Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="container">
        <div class="flip-card">
            <div class="flip-card-inner">

                <div class="flip-card-front">
                    <form id="registerForm" method="POST" action="{{ url('/register') }}">
                        @csrf
                        <h1><i class="fas fa-user-plus"></i> Crear Cuenta</h1>
                        
                        <div class="input-container">
                            <input type="text" placeholder="Nombre completo" name="name" required>
                            <i class="fas fa-user"></i>
                        </div>
                        
                        <div class="input-container">
                            <input type="email" placeholder="Correo electrónico" name="username" required>
                            <i class="fas fa-envelope"></i>
                        </div>
                        
                        <div class="input-container">
                            <input type="password" placeholder="Contraseña" name="password" required>
                            <i class="fas fa-lock"></i>
                        </div>
                        
                        <button type="submit" class="btn primary">
                            <i class="fas fa-user-plus"></i> Crear Cuenta
                        </button>
                    </form>

                    <div class="auth-links">
                        <a href="{{ url('/login') }}" class="btn secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Login
                        </a>
                    </div>

                    @if(session('error'))
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="success-message">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

</body>

</html>
