<x-layouts.app titulo="Crear empleados">
    <form action="/empleados" method="post">
        @csrf
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre">
        <label for="numero">Numero</label>
        <input type="text" name="numero" id="numero">
        <label for="fechanac">Fecha de nacimiento</label>
        <input type="text" name="fechanac" id="fechanac">
        <label for="codpostal">codpostal</label>
        <input type="text" name="codpostal" id="codpostal">
        <label for="departamento_id">departamento_id</label>
        <input type="text" name="departamento_id" id="departamento_id">
        <button type="submit">Crear empleado</button>
    </form>
</x-layouts.app>
