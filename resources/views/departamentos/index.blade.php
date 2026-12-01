<x-layouts.app titulo="Listado de departamentos">
    <table>
        <thead>
            <th>Código</th>
            <th>Denominación</th>
            <th>Acciones</th>
        </thead>
        <tbody>
            @foreach ($departamentos as $departamento)
                <tr>
                    <td>{{ $departamento->codigo }}</td>
                    <td>{{ $departamento->denominacion }}</td>
                    <td>
                        <form action="/departamentos/{{ $departamento->id }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layouts.app>
