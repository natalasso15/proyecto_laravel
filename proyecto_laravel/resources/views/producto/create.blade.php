<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Agregar Chocolate Orgánico</title>

</head>
<body>

<div class="contenedor">

    <h1>Agregar producto</h1>

    <form action="/productos" method="POST" enctype="multipart/form-data">


        <input 
            type="text" 
            name="nombre" 
            placeholder="Nombre del producto"
            required
        >

        <textarea 
            name="descripcion" 
            placeholder="Descripción del producto"
            rows="5"
            required
        ></textarea>

        <input 
            type="number" 
            step="0.01"
            name="precio" 
            placeholder="Precio"
            required
        >

        <input 
            type="file" 
            name="imagen"
            required
        >

        <button type="submit">
            Guardar Producto
        </button>

    </form>

</div>

</body>
</html>