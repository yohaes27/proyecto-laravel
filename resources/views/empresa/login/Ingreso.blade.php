<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Barber Lashes - Iniciar Sesión</title>
    <link rel="stylesheet" href="{{ asset('css/css_logi/ingreso.css') }}">


    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-cover bg-center h-screen " id="ima"
    style="background-image: url('{{ asset('imagenes/fondo_4.jpg') }}');">




   
        <div class="flex items-center justify-center h-screen bg-cover bg-center" id="imagen" style="background-image: url(url('{{ asset('imagenes/fondo_4.jpg') }}');">
            <div class="bg-white bg-opacity-90 p-8 rounded-2xl shadow-lg max-w-md w-full text-center">

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <h1 class="text-4xl font-extrabold text-blue-600 mb-4">
                        BARBER <span class="text-red-500">LASHES</span>
                    </h1>

                    <!-- Email -->
                    <input id="email" type="email" name="email" placeholder="Ingresa tu correo electrónico"
                        value="{{ old('email') }}"
                        class="w-full px-4 py-2 mb-4 border rounded-md @error('email') border-red-500 @enderror" required
                        autocomplete="email" autofocus>
                    @error('email')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <!-- Password -->
                    <input id="password" type="password" name="password" placeholder="Ingresa tu contraseña"
                        class="w-full px-4 py-2 mb-4 border rounded-md @error('password') border-red-500 @enderror" required
                        autocomplete="current-password">
                    @error('password')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <!-- Botón -->
                    <button type="submit"
                        class="bg-red-600 text-white px-6 py-2 rounded-md w-full hover:bg-red-700 transition">
                        Ingresar
                    </button>

                    <!-- Links -->
                    <div class="flex justify-between mt-4 text-sm">
                        <a href="{{ route('crear.cuenta') }}" class="text-blue-600 hover:underline">Crear Cuenta</a>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline">Recuperar
                                Contraseña</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    


</body>

</html>
