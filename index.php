<?php
$invitado = isset($_GET['invitado']) ? htmlspecialchars($_GET['invitado']) : 'Familia Flores Fernández';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Esther & Rodrigo | Invitación</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: #F4F1EA;
            font-family: 'Montserrat', sans-serif;
        }

        .font-title {
            font-family: 'Cinzel', serif;
        }

        .sobre-lineas {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 5;
            background-image: linear-gradient(to top right, rgba(165, 155, 135, 0.15) 49.8%, transparent 50.2%), linear-gradient(to top left, rgba(165, 155, 135, 0.15) 49.8%, transparent 50.2%);
            background-size: 50% 100%;
            background-repeat: no-repeat;
        }

        .sobre-lineas::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: linear-gradient(to bottom right, transparent 49.8%, rgba(165, 155, 135, 0.08) 50.2%), linear-gradient(to bottom left, transparent 49.8%, rgba(165, 155, 135, 0.08) 50.2%);
            background-size: 50% 100%;
            background-repeat: no-repeat;
        }

        .flor-decorativa {
            position: absolute;
            background-size: contain;
            background-repeat: no-repeat;
            pointer-events: none;
            opacity: 0.25;
            z-index: 2;
        }

        .flor-izq {
            bottom: 0;
            left: 0;
            width: 35vw;
            height: 65vh;
            background-position: left bottom;
            background-image: url('https://images.unsplash.com/photo-1526047932273-341f2a7631f9?q=80&w=500');
            mix-blend-mode: multiply;
        }

        .flor-der {
            top: 0;
            right: 0;
            width: 30vw;
            height: 55vh;
            background-position: right top;
            background-image: url('https://images.unsplash.com/photo-1526047932273-341f2a7631f9?q=80&w=500');
            mix-blend-mode: multiply;
        }

        .lacre-sello {
            width: 90px;
            height: 90px;
            background: radial-gradient(circle, #E0433A 30%, #C02E26 70%, #901C17 100%);
            border-radius: 48% 52% 45% 55% / 52% 45% 55% 48%;
            box-shadow: inset 0 3px 6px rgba(255, 255, 255, 0.4), 0 6px 15px rgba(144, 28, 23, 0.45), 0 2px 4px rgba(0, 0, 0, 0.2);
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .lacre-sello::before {
            content: '';
            position: absolute;
            inset: 10px;
            border-radius: 50%;
            border: 2px solid rgba(0, 0, 0, 0.15);
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.15);
        }

        .lacre-texto {
            font-family: 'Cinzel', serif;
            color: rgba(255, 255, 255, 0.85);
            font-size: 1.3rem;
            font-weight: 600;
            text-shadow: -1px -1px 1px rgba(0, 0, 0, 0.3), 1px 1px 1px rgba(255, 255, 255, 0.2);
            z-index: 10;
        }
    </style>
</head>

<body class="relative flex items-center justify-center transition-opacity duration-700">
    <div class="absolute inset-0 opacity-[0.04] pointer-events-none z-10" style="background-image: url('https://www.transparenttextures.com/patterns/paper.png');"></div>
    <div class="sobre-lineas"></div>
    <div class="flor-decorativa flor-izq"></div>
    <div class="flor-decorativa flor-der"></div>
    <div class="relative z-20 flex flex-col items-center justify-between h-[75vh] max-w-2xl px-4 text-center">
        <div class="mt-4">
            <p class="text-gray-600 font-medium text-sm md:text-base tracking-widest uppercase opacity-80"><?php echo $invitado; ?></p>
        </div>
        <div class="flex flex-col items-center justify-center my-auto">
            <h1 class="font-title text-4xl md:text-6xl text-gray-800 tracking-wide font-light mb-5">Daniela & Erick</h1>
            <p class="text-gray-500 italic text-sm md:text-lg tracking-wide font-light max-w-md">Te invitan a celebrar con ellos este gran día.</p>
        </div>
        <div class="flex flex-col items-center gap-8 mb-6">
            <button onclick="abrirInvitacion()" class="lacre-sello flex items-center justify-center transform hover:scale-110 active:scale-95 focus:outline-none"><span class="lacre-texto">DE</span></button>
            <button onclick="abrirInvitacion()" class="text-gray-700 border border-gray-400 px-12 py-2.5 rounded-full hover:bg-gray-800 hover:text-white hover:border-gray-800 transition duration-300 tracking-[0.2em] text-[11px] uppercase shadow-sm font-semibold focus:outline-none">Ver Invitación</button>
        </div>
    </div>
    <script>
        function abrirInvitacion() {
            document.body.style.opacity = '0';
            setTimeout(() => {
                // Al pasarle ?musica=true, la invitación sabe que debe sonar
                window.location.href = 'invitacion.php?musica=true';
            }, 400);
        }
    </script>
</body>

</html>