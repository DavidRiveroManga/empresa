<table>
    <thead>
        <th>Código</th>
        <th>Denominación</th>
    </thead>
    <tbody>
        @foreach ($departamentos as $departamento)
            <tr>
                <td>{{ $departamento->codigo }}</td>
                <td>{{ $departamento->denominacion }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
