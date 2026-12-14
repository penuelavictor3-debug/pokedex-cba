<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokédex CBA</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f3f6;
            margin: 0;
            padding: 40px 15px;
        }

        .contenedor {
            max-width: 450px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 12px #0002;
        }

        h1 {
            color: #e33535;
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 15px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            padding: 12px 25px;
            background: #e33535;
            color: white;
            border: none;
            border-radius: 8px;
        }

        a {
            display: block;
            margin-top: 20px;
            color: #2864bd;
        }
    </style>
</head>

<body>
    <div class="contenedor">
        <h1>Pokédex CBA</h1>
        <p>Busca tu Pokémon favorito</p>

        <form action="pokemon.php" method="GET">
            <label for="pokemon">Nombre o ID del Pokémon:</label>

            <input type="text" id="pokemon"
                   name="pokemon"
                   placeholder="Ej: pikachu o 25"
                   required>

            <button type="submit">Buscar Pokémon</button>
        </form>

        <a href="equipo.php">Ver mi equipo</a>
    </div>
</body>
</html>
