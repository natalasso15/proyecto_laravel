<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">

        <h1 class="text-3xl font-bold text-center mb-6">
            Crear Cuenta
        </h1>

        <form action="/register" method="POST">

            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Nombre
                </label>

                <input
                    type="text"
                    name="name"
                    class="w-full border rounded-lg p-3"
                    placeholder="Tu nombre"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Correo
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-lg p-3"
                    placeholder="correo@ejemplo.com"
                    required
                >
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold">
                    Contraseña
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border rounded-lg p-3"
                    placeholder="********"
                    required
                >
            </div>

            <button
                type="submit"
                class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition"
            >
                Registrarse
            </button>

        </form>

    </div>

</body>
</html>