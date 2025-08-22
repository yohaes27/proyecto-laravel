<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo</title>
    <link rel="stylesheet" href="{{ asset('css/catalogo_Estilo/catalogo.css') }}">
</head>

<body>


    @if(Session::has('mensaje'))
        {{Session::get('mensaje')}}
    @endif
    <header>
        <h1>Catalogo Barber Lashes</h1>
        <nav>
            {{-- no se usa --}}
            {{-- <a href="index.php?accion=iniciarSecion">Iniciar Secion</a> --}}

        </nav>
    </header>

    <div class="contenedor">

        {{-- hombres --}}

        <div class="hombres">
            <h3>Catalogo de servicios</h3>

            <div id="mostrar">
                <table>

                    <a href="{{ url('/admin') }} ">Registrar nuevo enpleado</a>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>descriccion</th>
                            <th>Precio</th>
                            <th>Foto</th>
                            <th>Accion</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($servicios as $datos)
                            <tr>
                                <td>{{ $datos->id }}</td>
                                <td>{{ $datos->nombre }}</td>
                                <td>{{ $datos->descripcion }}</td>
                                <td>{{ $datos->precio }}</td>
                                <td> <img src="{{ asset('/storage') . '/' . $datos->Foto }}" height="80px"
                                        width="80px" alt=""></td>
                                <td>
                                    <a href="{{ url('catalogo/' . $datos->id . '/edit') }}">editar</a>
                                    |
                                    <form action="{{ url('catalogo/' . $datos->id) }}" method="POST">
                                        @csrf
                                        {{ method_field('DELETE') }}
                                        <input type="submit" onclick="return confirm('¿Deseas eliminar?')"
                                            value="Eliminar">
                                    </form>

                                </td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
            </div>



        </div>

        <!-- mujeres -->

        <div class="mujeres">
            <h3>Catalogo de Proctos</h3>

            <div id="mostrar">
                <h2> </h2>
                <div class="contenido">
                    <p></p>
                    <h4></h4>
                </div>
            </div>

        </div>


    </div>


    {{-- <div class="qr"> 
        <h4>Escanea para ir al catálogo</h4>
        <img src="Vista/imagenes/imgQR/qr.png" alt="Código QR" />
    </div>
    </div>  --}}



</body>

</html>
