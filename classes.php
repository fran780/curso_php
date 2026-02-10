<?php

declare(strict_types=1);

class SuperHero
{
    //propiedades y métodos
    public function __construct( //metodo constructor ademas estan como promoted properties
        private string $name,
        public array $powers,
        public string $planet
    ) {}

    public function attack()
    {
        return "¡this->name ataca con sus poderes!";
    }

    public function show_all() // sirve para ver los elementos en modo array mediante un var_dump
    {
        return get_object_vars($this);
    }

    public function description()
    {
        $powers = implode(", ", $this->powers); //el implode O join sirve para convertir un array en una cadena de texto
        return "$this->name es un superhéroe que viene de $this->planet y tiene los siguientes poderes: $powers";
    }

    public static function random () { //devuelve un heroe aletorio con sus datos
        $names = ["Thor", "Spiderman", "Wolverine", "Ironman", "Hulk"];
        $powers = [
            ["Superfuerza", "Volar", "Rayos laser",],
            ["Superfuerza", "Saltar","Correr"],
            ["Regeneracion", "Garras de adamantium", "Superfuerza"],
            ["Superfuerza", "Volar", "Rayos láser"],
            ["Superfuerza", "Super agilidad", "Cambio de tamaño"],
        ];
        $planets = ["Asgard", "HulkWorld", "Krypton", "Tierra"];

        $name = $names[array_rand($names)];
        $power = $powers[array_rand($powers)];
        $planet = $planets[array_rand($planets)];

        return new self($name, $power, $planet); //instancia del objeto
    }
}

//método estático
//SuperHero::random();

$hero = SuperHero::random(); //metodo estatico
echo $hero->description();

// llamar los objetos mediante un metodo constructor
/*$hero = new SuperHero("CR7", ["Superfuerza", "super calzones rojos", "rayos laser"], "Krypton"); //objeto
echo $hero->description();*/
//Las promoted properties sirven para definir las propiedades directamente en el constructor sin tener que repetir