<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">

        <h1 class="text-3xl font-bold text-center mb-6">
            Iniciar Sesión
        </h1>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">

            @csrf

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
                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition"
            >
                Entrar
            </button>

        </form>

        <div class="mt-6 text-center">

            <p class="text-gray-600">
                ¿No tienes cuenta?
            </p>

            <a
                href="{{ route('register') }}"
                class="text-blue-600 font-semibold hover:underline"
            >
                Crear cuenta
            </a>

        </div>

    </div>

</body>
</html>