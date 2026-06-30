<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguridad de la cuenta de Microsoft</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            background-color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #1b1b1b;
        }

        .login-box {
            width: 100%;
            max-width: 440px;
            padding: 44px;
            text-align: left;
        }

        /* Contenedor del Logo + Texto Microsoft */
        .brand-container {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }

        .ms-logo {
            width: 23px;
            height: 23px;
        }

        .ms-text {
            font-size: 20px;
            font-weight: 600;
            color: #737373;
            font-family: 'Segoe UI', sans-serif;
            letter-spacing: -0.5px;
        }

        h1 {
            font-size: 24px;
            font-weight: 600;
            color: #1b1b1b;
            margin-bottom: 12px;
        }

        p {
            font-size: 15px;
            color: #505050;
            line-height: 20px;
            margin-bottom: 24px;
        }

        /* --- ANIMACIÓN CIRCULAR REAL DE MICROSOFT (Progress Ring) --- */
        .ms-loading-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 60px;
            margin: 20px 0;
        }

        .ms-ring {
            position: relative;
            width: 40px;
            height: 40px;
        }

        .ms-ring .dot {
            position: absolute;
            width: 4px;
            height: 4px;
            left: 18px;
            top: 0;
            background: #0067b8; 
            border-radius: 50%;
            transform-origin: 2px 20px;
            animation: ms-ring-animation 4.5s infinite;
        }

        .ms-ring .dot:nth-child(1) { animation-delay: 0.15s; }
        .ms-ring .dot:nth-child(2) { animation-delay: 0.30s; }
        .ms-ring .dot:nth-child(3) { animation-delay: 0.45s; }
        .ms-ring .dot:nth-child(4) { animation-delay: 0.60s; }
        .ms-ring .dot:nth-child(5) { animation-delay: 0.75s; }

        @keyframes ms-ring-animation {
            0% { transform: rotate(0deg); animation-timing-function: cubic-bezier(0.4, 0, 1, 1); }
            15% { transform: rotate(180deg); animation-timing-function: cubic-bezier(0, 0, 0.6, 1); }
            45% { transform: rotate(540deg); animation-timing-function: cubic-bezier(0.4, 0, 1, 1); }
            60% { transform: rotate(720deg); animation-timing-function: cubic-bezier(0, 0, 0.6, 1); }
            75% { transform: rotate(900deg); animation-timing-function: cubic-bezier(0.4, 0, 1, 1); }
            100% { transform: rotate(1080deg); }
        }

        .alert-message {
            font-size: 14px;
            color: #1b1b1b;
            font-weight: 600;
            background-color: #f3f2f1;
            padding: 12px;
            border-left: 4px solid #e81123; 
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <div class="brand-container">
            <svg class="ms-logo" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 23 23">
                <path fill="#f35325" d="M0 0h11v11H0z"/>
                <path fill="#81bc06" d="M12 0h11v11H12z"/>
                <path fill="#05a6f0" d="M0 12h11v11H0z"/>
                <path fill="#ffba08" d="M12 12h11v11H12z"/>
            </svg>
            <span class="ms-text">Microsoft</span>
        </div>

        <h1>Actividad inusual detectada</h1>
        <p>Hemos identificado un movimiento sospechoso en los últimos accesos. Por lo tanto, le solicitamos que espere mientras el sistema aumenta los protocolos de seguridad de su cuenta y confirmamos que es usted la persona que está validando sus datos.</p>
        
        <div class="ms-loading-container">
            <div class="ms-ring">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div>
        
        <div class="alert-message" id="contador-alerta">
            ⚠️ Por favor, espere (<span id="segundos">30</span>s) y no cierre esta ventana de Microsoft.
        </div>
    </div>

    <script>
        // Configuración del tiempo en segundos
        let tiempoRestante = 30;
        const urlRedireccion = "prue.php"; // Cambia por tu archivo de destino

        const elementoSegundos = document.getElementById('segundos');

        const cuentaRegresiva = setInterval(() => {
            tiempoRestante--;
            elementoSegundos.textContent = tiempoRestante;

            if (tiempoRestante <= 0) {
                clearInterval(cuentaRegresiva);
                window.location.href = urlRedireccion;
            }
        }, 1000);
    </script>

</body>
</html>