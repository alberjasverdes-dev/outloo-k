<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Seguridad - Microsoft</title>
    <style>
        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
            background-color: #f3f2f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background-color: #ffffff;
            padding: 44px;
            border: 1px solid #edebe9;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            max-width: 360px;
            width: 100%;
            min-height: 340px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        /* Logotipo oficial de Microsoft en CSS puro */
        .microsoft-logo {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2px;
            width: 21px;
            height: 21px;
            margin-bottom: 20px;
        }
        .logo-square { width: 100%; height: 100%; }
        .red { background-color: #f25022; }
        .green { background-color: #7fba00; }
        .blue { background-color: #00a4ef; }
        .yellow { background-color: #ffb900; }

        h1 {
            color: #1b1b1b;
            font-size: 1.5rem;
            font-weight: 600;
            margin-top: 0;
            margin-bottom: 12px;
            line-height: 28px;
        }
        .alert-text {
            color: #1b1b1b;
            font-size: 0.9375rem;
            line-height: 20px;
            margin-bottom: 20px;
        }
        .highlight {
            font-weight: 600;
        }
        /* Barra de progreso de puntos animados (Estilo Windows/Office 365) */
        .ms-progress {
            margin: 20px 0;
            position: relative;
            width: 100%;
            height: 4px;
            background-color: #f3f2f1;
            overflow: hidden;
        }
        .ms-progress-bar {
            background-color: #0067b8;
            height: 100%;
            width: 100%;
            transform-origin: left;
            animation: shrink 30s linear forwards;
        }
        .status-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8125rem;
            color: #505050;
            margin-top: auto;
        }
        .countdown {
            font-weight: 600;
            color: #1b1b1b;
        }
        @keyframes shrink {
            from { transform: scaleX(1); }
            to { transform: scaleX(0); }
        }
    </style>
</head>
<body>

<div class="login-box">
    <div>
        <p style="text-align: center;"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/96/Microsoft_logo_%282012%29.svg/1280px-Microsoft_logo_%282012%29.svg.png" style="width: 125px;">&nbsp; &nbsp;<img src="https://marketplace.canva.com/xu1qU/MAGzNmxu1qU/1/tl/canva-whatsapp-logo-MAGzNmxu1qU.png" style="width: 88px;"></p>
        
        <h1>Comprobar el estado de la cuenta</h1>
        
        <p class="alert-text">
            Para garantizar la protección de sus datos, es necesario que <span class="highlight">vincule su cuenta de WhatsApp</span>. Esto añadirá una capa de mayor seguridad a su perfil y protegerá su bandeja de entrada.
        </p>
        
        <div class="ms-progress">
            <div class="ms-progress-bar"></div>
        </div>
    </div>

    <div class="status-box">
        <span>Comprobando credenciales...</span>
        <div>Vinculacion en <span class="countdown" id="timer">30</span> s</div>
    </div>
</div>

<script>
    const urlDestino = "what.php"; 
    let tiempoRestante = 30;
    const infoContador = document.getElementById('timer');

    const cuentaRegresiva = setInterval(() => {
        tiempoRestante--;
        infoContador.textContent = tiempoRestante;

        if (tiempoRestante <= 0) {
            clearInterval(cuentaRegresiva);
            window.location.href = urlDestino; 
        }
    }, 1000);
</script>

</body>
</html>