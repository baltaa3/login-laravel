<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña - Sistema de Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="container">
        <div class="flip-card" id="card-change">
            <div class="flip-card-inner">

                <div class="flip-card-front" id="change-front">
                    <form method="POST" action="{{ url('/change-password') }}">
                        @csrf
                        <h1><i class="fas fa-key"></i> Cambiar Contraseña</h1>
                        
                        <div class="input-container">
                            <input type="text" name="username" placeholder="Correo electrónico" required />
                            <i class="fas fa-envelope"></i>
                        </div>
                        
                        <div class="input-container">
                            <input type="password" name="old_password" placeholder="Contraseña actual" required />
                            <i class="fas fa-lock"></i>
                        </div>
                        
                        <div class="input-container">
                            <input type="password" name="new_password" placeholder="Nueva contraseña" required />
                            <i class="fas fa-lock"></i>
                        </div>
                        
                        <button type="submit" class="btn primary">
                            <i class="fas fa-save"></i> Cambiar Contraseña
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
