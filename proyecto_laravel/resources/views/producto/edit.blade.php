<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Producto</title>


</head>
<body>

<div class="contenedor">

    <h1>Editar Producto</h1>

    <form 
        action="/productos/{{ $producto->id }}" 
        method="POST" 
        enctype="multipart/form-data"
    >

        <input 
            type="text" 
            name="nombre"
            value="{{ $producto->nombre }}"
            required
        >

        <textarea 
            name="descripcion"
            rows="5"
            required
        >{{ $producto->descripcion }}</textarea>

        <input 
            type="number"
            step="0.01"
            name="precio"
            value="{{ $producto->precio }}"
            required
        >

        <img src="{{ asset('imagenes/'.$producto->imagen) }}">

        <input 
            type="file"
            name="imagen"
        >

        <button type="submit">
            Actualizar Producto
        </button>

    </form>

</div>

</body>
</html>