<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Asignaturas</title>
</head>
<body>
    <h1>Listado de asignaturas</h1>

    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Nivel</th>
        </tr>
        @foreach ($asignaturas as $a)
            <tr>
                <td>{{ $a->nombre }}</td>
                <td>{{ $a->nivel }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
