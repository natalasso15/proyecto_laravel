<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chocolate Orgánico</title

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chocolate Orgánico</title>

</head>
<body>

<header>

    <h1>Chocolate Orgánico</h1>

</header>

<section class="banner">

    <h2>El Mejor Chocolate Artesanal</h2>

    <p>100% Natural y Orgánico</p>

    <a href="/productos/create" class="btn">
        Agregar Producto
    </a>

</section>

<section class="productos">

@foreach($productos as $producto)

<div class="card">

    <img src="{{ asset('imagenes/'.$producto->imagen) }}">

    <div class="contenido">

        <h3>{{ $producto->nombre }}</h3>

        <p>{{ $producto->descripcion }}</p>

        <p class="precio">
            $ {{ $producto->precio }}
        </p>

        <a 
            href="/productos/{{ $producto->id }}/edit"
            class="boton"
        >
            Editar
        </a>

    </div>

</div>

@endforeach

</section>

<footer>

    <p>
        Proyecto Laravel - Venta de Chocolate Orgánico
    </p>

</footer>

</body>
</html>