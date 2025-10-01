<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido - Sistema de Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .welcome-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .welcome-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1), 0 0 0 1px rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            max-width: 500px;
            width: 100%;
            animation: fadeInUp 0.8s ease-out;
        }
        
        .welcome-icon {
            font-size: 4rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
        }
        
        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        
        .user-name {
            color: #2c3e50;
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .welcome-message {
            color: #4a5568;
            font-size: 1.1rem;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .welcome-actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn-welcome {
            padding: 15px 30px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-primary-welcome {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-primary-welcome:hover {
            background: linear-gradient(135deg, #5a6fd8, #6a4190);
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary-welcome {
            background: rgba(255,255,255,0.8);
            color: #4a5568;
            border: 2px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .btn-secondary-welcome:hover {
            background: rgba(255,255,255,0.95);
            color: #2d3748;
            border-color: #cbd5e0;
            transform: translateY(-2px);
        }
        
        .user-info {
            background: rgba(102, 126, 234, 0.1);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }
        
        .info-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 10px;
            color: #4a5568;
        }
        
        .info-item:last-child {
            margin-bottom: 0;
        }
        
        @media (max-width: 480px) {
            .welcome-card {
                padding: 40px 20px;
                margin: 10px;
            }
            
            .welcome-title {
                font-size: 2rem;
            }
            
            .user-name {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="welcome-container">
        <div class="welcome-card">
            <div class="welcome-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            
            <h1 class="welcome-title">¡Bienvenido!</h1>
            
            <div class="user-name">
                {{ session('usuario_nombre') ?? 'Usuario' }}
            </div>
            
            <div class="user-info">
                <div class="info-item">
                    <i class="fas fa-check-circle" style="color: #48bb78;"></i>
                    <span>Sesión iniciada correctamente</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-clock" style="color: #667eea;"></i>
                    <span>{{ date('d/m/Y H:i') }}</span>
                </div>
            </div>
            
            <p class="welcome-message">
                Has accedido exitosamente al sistema. 
                Aquí puedes gestionar tu cuenta y acceder a todas las funcionalidades disponibles.
            </p>
            
            <div class="welcome-actions">
                <a href="{{ url('/change-password') }}" class="btn-welcome btn-primary-welcome">
                    <i class="fas fa-key"></i>
                    Cambiar Contraseña
                </a>
                
                <a href="{{ url('/logout') }}" class="btn-welcome btn-secondary-welcome">
                    <i class="fas fa-sign-out-alt"></i>
                    Cerrar Sesión
                </a>
            </div>
        </div>
    </div>
</body>

</html>
