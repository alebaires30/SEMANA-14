<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MiController extends Controller
{
    public function index(){
        
        /* Crear tres variables,
        Una que guarde su nombre, 
        otra que guarde su fecha de nacimiento
        y una tercera que sea un arreglo con
        el nombre de sus comidas favoritas
        */

        $nombre = "Alejandra Baires";
        $fechaNacimiento = "2006-04-30";
        $comidasFavoritas = ["Hamburguesas", "Pizzas", "Pupusas"];

        return view('pagina', compact('nombre', 'fechaNacimiento', 'comidasFavoritas'));
    }

    public function catalogo2(){
        $sorbetes = [
            ['id' => 1, 'nombre' => 'Café Expresso', 'precio' => '1.90'],
            ['id' => 2, 'nombre' => 'Queso con Fresa', 'precio' => '2.00'],
            ['id' => 3, 'nombre' => 'Ron con Pasas', 'precio' => '2.10'],
            ['id' => 4, 'nombre' => 'Napolitano', 'precio' => '1.95'],
            ['id' => 5, 'nombre' => 'Choco Cereza', 'precio' => '2.05']
        ];

        return view('sorbetes', compact('sorbetes'));
    }

    private $cereales = [
        ['id' => 1, 'nombre' => 'Golden Crunch', 'precio' => '2.85'],
        ['id' => 2, 'nombre' => 'Choco Balls', 'precio' => '2.95'],
        ['id' => 3, 'nombre' => 'Honey Stars', 'precio' => '3.10'],
        ['id' => 4, 'nombre' => 'Berry Mix', 'precio' => '3.00'],
        ['id' => 5, 'nombre' => 'Cocoa Pops', 'precio' => '2.90']
    ];

    public function catalogo(){


        $cereales = $this->cereales;
         //Crear otro arreglo asociativo con 5 elementos
        //y tres campos con el id incluido
        return view('cereales', compact('cereales'));
    }

    public function ver($id){
        $cereal = collect($this->cereales)->firstWhere('id', $id);
        return view('cereal', compact('cereal'));
    }
}
