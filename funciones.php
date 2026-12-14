<?php
function consultarPokemon($busqueda) {
    $busqueda = strtolower(trim($busqueda));
    $busqueda = urlencode($busqueda);

    $url = "https://pokeapi.co/api/v2/pokemon/" . $busqueda;

    $opciones = [
        "http" => [
            "timeout" => 5
        ]
    ];

    $contexto = stream_context_create($opciones);
    $respuesta = @file_get_contents($url, false, $contexto);

    if ($respuesta === false) {
        return null;
    }

    $pokemon = json_decode($respuesta, true);

    if (!is_array($pokemon) || !isset($pokemon["id"])) {
        return null;
    }

    return $pokemon;
}

function nombreBonito($texto) {
    return ucfirst(str_replace("-", " ", $texto));
}
?>
