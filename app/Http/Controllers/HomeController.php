<?php

namespace App\Http\Controllers;

use App\Models\Pagina;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function empresa(){
        $datos["nombre"]="Diego Fernando Avilez Tzec";
        $datos["fecha"]="2026-02-03";
        $datos["actividad"]="Desarollo de Software";
        $datos["descripcion_about"]="Empresa dedicada al desarrollo de software a la medida de sus clientes";
        $datos["texto_ejemplo"]="Aquí va la descripción del texto de ejemplo";

        //$usuarios=new Pagina();
        //$datos["listadousuarios"]=$usuarios->ObtenerListados();
        return view('empresa',$datos);
    }

    public function __invoke(){
        return view('hello');
    }
}
