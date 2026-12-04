<x-layouts.app>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
    </head>

    <body>
        <table>
            <thead>
                <th>Nombre</th>
                <th>numero</th>
                <th>Fecha nacimiento</th>
                <th>Codigo postal</th>
                <th>departamento_id</th>
                <th colspan="2">Acciones</th>
            </thead>
            <tbody>
                @foreach ($empleados as $empleado)
                    <tr>
                        <td>{{ $empleado->nombre }}</td>
                        <td>{{ $empleado->numero }}</td>
                        <td>{{ $empleado->fechanac }}</td>
                        <td>{{ $empleado->codpostal }}</td>
                        <td>{{ $empleado->departamento_id }}</td>
                        <td>
                            <form action="/empleados/{{ $empleado->id }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                        <td>
                            <a href="/empleados/{{ $empleado->id }}/edit">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>

    </html>
</x-layouts.app>
