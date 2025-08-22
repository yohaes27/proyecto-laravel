<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>editar</title>
</head>
<body>
    <h3>Formulario de editar </h3>

        
    <a href="{{ url('/catalogo') }}">catalogo</a><br>
    <form action="{{ url('catalogo'). '/' . $Servicio->id}}" method="POST" enctype="multipart/form-data">
        
        @csrf
        @method('PUT')

        <input type="text"  value="{{$Servicio->nombre}}" name="nombre" id="nombre" placeholder="Ingresar nombre cervicio"><br>

        <textarea name="descripcion"  id="descripcion" cols="30" rows="10">{{$Servicio->descripcion}}</textarea><br>

        <input type="number" value="{{$Servicio->precio}}" name="precio" id="precio" placeholder="Ingrese el precio"><br>
        
        <input type="file"  name="Foto" id="Foto"><br>
         @if(isset($Servicio->Foto))

            <img src="{{asset('storage') .   '/' .$Servicio->Foto }}" height="220px" width="220px" alt="">
        
        @endif
        
        <input type="submit" value="Actualizar">
        
    </form>

</body>
</html>