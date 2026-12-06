<?php
// Array asociativo de misiones
$misiones = [
    [
        'id' => 1,
        'nombre' => 'El despertar de Gartua',
        'dificultad' => 'Difícil',
        'recompensa' => 500000,
        'clase' => 'Gladiador',
        'descripcion' => 'Acaba con el Gartua de la Eternidad'
    ],
    [
        'id' => 2,
        'nombre' => 'Festival de Shugo',
        'dificultad' => 'Fácil',
        'recompensa' => 120000,
        'clase' => 'Templario',
        'descripcion' => 'Juega 3 veces a cada uno de los minijuegos de Shugo'
    ],
    [
        'id' => 3,
        'nombre' => 'El poder de los Balaur',
        'dificultad' => 'Difícil',
        'recompensa' => 350000,
        'clase' => 'Cantor',
        'descripcion' => 'Enfréntate a poderosos enemigos y descubre los secretos de los Balaur.'
    ],
    [
        'id' => 4,
        'nombre' => 'Expedición a las tierras olvidadas',
        'dificultad' => 'Media',
        'recompensa' => 180000,
        'clase' => 'Hechicero',
        'descripcion' => 'Investiga una zona desconocida llena de criaturas peligrosas.'
    ],
    [
        'id' => 5,
        'nombre' => 'El señor de las sombras',
        'dificultad' => 'Media',
        'recompensa' => 70000,
        'clase' => 'Asesino',
        'descripcion' => 'Derrota a un poderoso enemigo que amenaza el equilibrio de Atreia.'
    ],
    [
        'id' => 6,
        'nombre' => 'Emisario del abismo',
        'dificultad' => 'Fácil',
        'recompensa' => 60000,
        'clase' => 'Arquero',
        'descripcion' => 'Derrota a 3 comandantes o comandantes supremos.'
    ],
    [
        'id' => 7,
        'nombre' => 'Cazarecompensas del inframundo',
        'dificultad' => 'Díficil',
        'recompensa' => 600000,
        'clase' => 'Espiritualista',
        'descripcion' => 'Acaba con la Vigilante Kaira 5 veces.'
    ],
    [
        'id' => 8,
        'nombre' => 'Maestro de pesadillas',
        'dificultad' => 'Legendaria',
        'recompensa' => 1000000,
        'clase' => 'Clérigo',
        'descripcion' => 'Derrota a la aparición de Zikel en menos de 1 minuto.'
    ]
];

// Array asociativo de personajes disponibles

// Array asociativo de personajes disponibles
$personajes = [
    'Gladiador' => [
        'nombre' => 'Gladiador',
        'clase' => 'Gladiator'
    ],
    'Cantor' => [
        'nombre' => 'Cantor',
        'clase' => 'Chanter'
    ],
    'Asesino' => [
        'nombre' => 'Asesino',
        'clase' => 'Assassin'
    ],
    'Hechicero' => [
        'nombre' => 'Hechicero',
        'clase' => 'Sorcerer'
    ],
    'Clerigo' => [
        'nombre' => 'Clérigo',
        'clase' => 'Cleric'
    ],
    'Templario' => [
        'nombre' => 'Templario',
        'clase' => 'Templar'
    ],
    'Espiritualista' => [
        'nombre' => 'Espiritualista',
        'clase' => 'Spirit Master'
    ],
    'Arquero' => [
        'nombre' => 'Arquero',
        'clase' => 'Ranger'
    ]
];

// Arrayy indexado de razas
$razas = ['Elyos', 'Asmodiano'];

// Array indexado de dificultades
$dificultades = ['Fácil', 'Media', 'Difícil', 'Legendaria'];
?>