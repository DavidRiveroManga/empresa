<x-layouts.app>
    <h1>Editar empleado</h1>
    <form action="/empleados/{{ $empleado->id }}" method="post">
        @csrf
        @method('PUT')
        <div>
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ $empleado->nombre }}">
        </div>
        <div>
            <label for="numero">Numero</label>
            <input type="text" name="numero" id="numero" value="{{ $empleado->numero }}">
        </div>
        <div>
            <label for="fechanac">Fecha de nacimiento</label>
            <input type="text" name="fechanac" id="fechanac" value="{{ $empleado->fechanac }}">
        </div>
        <div>
            <label for="codpostal">codpostal</label>
            <input type="text" name="codpostal" id="codpostal" value="{{ $empleado->codpostal }}">
        </div>
        <div>
            <label for="departamento_id">departamento_id</label>
            <input type="text" name="departamento_id" id="departamento_id" value="{{ $empleado->departamento_id }}">
        </div>
        <button type="submit">Actualizar</button>
    </form>
</x-layouts.app>
