<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>administrador</title>
</head>
<body>
    <h2>formurario de nuevos servisios</h2>
    <a href="{{'/catalogo'}}">catalogo</a><br>
    <form action="" method="POST" enctype="multipart/form-data">
        
        @csrf
        

        <input type="text" name="nombre" id="nombre" placeholder="Ingresar nombre cervicio"><br>

        <textarea name="descripcion" id="descripcion" cols="30" rows="10"></textarea><br>

        <input type="number" name="precio" id="precio" placeholder="Ingrese el precio"><br>
        
        <input type="file" name="Foto" id="Foto"><br>
        
        <input type="submit" value="Guardar">
        
    </form>

</body>
</html>