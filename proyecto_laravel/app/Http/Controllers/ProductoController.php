<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class usuarioController extends Controller
{
    // Mostrar productos
    public function index()
    {
        $productos = Producto::all();

        return view('productos.index', compact('productos'));
    }

    // Guardar producto
    public function store(Request $request)
    {
        $imagen = time().'.'.$request->imagen->extension();

        $request->imagen->move(public_path('imagenes'), $imagen);

        Producto::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'imagen' => $imagen
        ]);

        return redirect('/productos');
    }

    
}
