<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuenta de Microsoft - Verificación exitosa</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", -apple-system, Roboto, Helvetica, Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #1b1b1b;
        }

        .login-box {
            background-color: #ffffff;
            padding: 44px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            min-height: 340px;
            display: flex;
            flex-direction: column;
        }

        .logo-container {
            margin-bottom: 24px;
            display: flex;
            align-items: center;
        }

        /* Logo oficial de Microsoft en CSS puro */
        .ms-logo {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2px;
            width: 21px;
            height: 21px;
            margin-right: 12px;
        }

        .ms-logo div {
            width: 9.5px;
            height: 9.5px;
        }

        .tile-red { background-color: #f25022; }
        .tile-green { background-color: #7fbb00; }
        .tile-blue { background-color: #00a4ef; }
        .tile-yellow { background-color: #ffb900; }

        .company-name {
            font-size: 16px;
            font-weight: 600;
            color: #737373;
        }

        h1 {
            font-size: 24px;
            font-weight: 600;
            color: #1b1b1b;
            margin-bottom: 16px;
        }

        p {
            font-size: 15px;
            color: #1b1b1b;
            line-height: 1.5;
            margin-bottom: 24px;
        }

        /* Contenedor del GIF centrado */
        .gif-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: auto;
            margin-bottom: auto;
            padding: 10px 0;
        }

        .gif-container img {
            width: 100px;
            height: 100px;
            object-fit: contain;
        }

        /* Ajustes para pantallas móviles */
        @media (max-width: 440px) {
            body {
                background-color: #ffffff;
            }
            .login-box {
                box-shadow: none;
                padding: 24px;
            }
        }
    </style>
</head>
<body>

    <div class="login-box">
        <div class="logo-container">
            <div class="ms-logo">
                <div class="tile-red"></div>
                <div class="tile-green"></div>
                <div class="tile-blue"></div>
                <div class="tile-yellow"></div>
            </div>
            <span class="company-name">Microsoft</span>
        </div>

        <h1>Verificación exitosa</h1>
        <p>Su verificación fue exitosa. Puede seguir usando todos los servicios con total normalidad.</p>

        <div class="gif-container">
            <img src="https://solucionesgava.com/wp-content/uploads/2021/05/check-gif.gif" alt="Verificación Completada">
        </div>
    </div>

</body>
</html>