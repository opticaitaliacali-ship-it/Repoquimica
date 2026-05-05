<?php
// index.php - Historia de la Química (versión mejorada y moderna)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historia de la Química</title>

    <!-- Fuente -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Animaciones AOS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

    <style>
        :root {
            --bg: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            --card: rgba(255,255,255,0.08);
            --text: #ffffff;
        }

        body.light {
            --bg: linear-gradient(135deg, #e3f2fd, #ffffff);
            --card: rgba(0,0,0,0.05);
            --text: #222;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
            transition: all 0.3s ease;
        }

        header {
            text-align: center;
            padding: 60px 20px 30px;
        }

        header h1 {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        header p {
            opacity: 0.8;
        }

        .toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 15px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .timeline {
            position: relative;
            max-width: 1000px;
            margin: auto;
            padding: 20px;
        }

        .timeline::after {
            content: '';
            position: absolute;
            width: 4px;
            background: rgba(255,255,255,0.2);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -2px;
        }

        .item {
            padding: 20px 40px;
            position: relative;
            width: 50%;
        }

        .item.left { left: 0; }
        .item.right { left: 50%; }

        .card {
            background: var(--card);
            border-radius: 20px;
            padding: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .card img {
            width: 100%;
            border-radius: 15px;
            margin-bottom: 10px;
        }

        .item::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            right: -10px;
            background: #00d4ff;
            border-radius: 50%;
            top: 30px;
        }

        .item.right::before {
            left: -10px;
        }

        footer {
            text-align: center;
            padding: 30px;
            opacity: 0.7;
        }

        @media screen and (max-width: 768px) {
            .item, .item.right {
                width: 100%;
                left: 0;
            }

            .timeline::after {
                left: 20px;
            }

            .item::before {
                left: 10px;
            }
        }
    </style>
</head>
<body>

<button class="toggle" onclick="toggleMode()">Modo 🌙/☀️</button>

<header>
    <h1>Historia de la Química</h1>
    <p>Línea del tiempo interactiva con animaciones</p>
</header>

<div class="timeline">

<?php
$etapas = [
    ["titulo"=>"Alquimia","desc"=>"Búsqueda de la transmutación de metales y el elixir de la vida.","img"=>"https://upload.wikimedia.org/wikipedia/commons/6/6e/Alchemist.jpg"],
    ["titulo"=>"Química Antigua","desc"=>"Egipto y Grecia desarrollan procesos químicos básicos.","img"=>"https://upload.wikimedia.org/wikipedia/commons/3/3a/Egyptian_chemical.jpg"],
    ["titulo"=>"Revolución Científica","desc"=>"Inicio del método experimental en química.","img"=>"https://upload.wikimedia.org/wikipedia/commons/2/2a/Robert_Boyle.jpg"],
    ["titulo"=>"Química Moderna","desc"=>"Tabla periódica y teoría atómica.","img"=>"https://upload.wikimedia.org/wikipedia/commons/0/0c/Mendeleev.jpg"],
    ["titulo"=>"Química Contemporánea","desc"=>"Nanotecnología, bioquímica y nuevos materiales.","img"=>"https://upload.wikimedia.org/wikipedia/commons/5/5c/Laboratory_modern.jpg"]
];

$i = 0;
foreach($etapas as $e){
    $side = ($i % 2 == 0) ? 'left' : 'right';
    echo "
    <div class='item $side' data-aos='fade-up'>
        <div class='card'>
            <img src='{$e['img']}' alt=''>
            <h2>{$e['titulo']}</h2>
            <p>{$e['desc']}</p>
        </div>
    </div>
    ";
    $i++;
}
?>

</div>

<footer>
    <p>Proyecto interactivo - Historia de la Química</p>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
AOS.init();

function toggleMode(){
    document.body.classList.toggle('light');
}
</script>

</body>
</html>