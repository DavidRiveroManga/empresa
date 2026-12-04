<?php

use Illuminate\Database\DatabaseManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/hola', function () {
//     return view('hola');
// });

Route::view('/hola', 'hola');

Route::get('/saludo', function () {
    $nombre = request('nombre');
    return "Hola, $nombre.";
});

Route::get('/misaludo/{nombre}/{apellidos?}', function ($nombre, $apellidos = 'López') {
    // return view('misaludo', compact('nombre', 'apellidos'));
    return view('misaludo', [
        'nombre' => $nombre,
        'apellidos' => $apellidos,
    ]);
});

Route::get('/departamentos', function () {
    $departamentos = DB::select('SELECT * FROM departamentos ORDER BY codigo');
    return view('departamentos.index', [
        'departamentos' => $departamentos,
    ]);
});

Route::get('/departamentos/create', function () {
    return view('departamentos.create');
});

Route::post('/departamentos', function () {
    $codigo = request('codigo');
    $denominacion = request('denominacion');

    DB::insert('INSERT INTO departamentos (codigo, denominacion)
                VALUES (?, ?)', [
        $codigo,
        $denominacion,
    ]);

    return redirect('/departamentos');
});

Route::delete('/departamentos/{id}', function ($id) {
    DB::delete('DELETE FROM departamentos WHERE id = ?', [$id]);
    return redirect('/departamentos');
});

Route::get('/departamentos/{id}/edit', function ($id) {
    $departamentos = DB::select('SELECT * FROM departamentos WHERE id = ?', [$id]);
    if (count($departamentos) === 0) {
        abort(404);
    }
    $departamento = $departamentos[0];
    return view('departamentos.edit', [
        'departamento' => $departamento,
    ]);
});

Route::put('/departamentos/{id}', function ($id) {
    $codigo = request('codigo');
    $denominacion = request('denominacion');

    DB::update('UPDATE departamentos
                   SET codigo = ?,
                       denominacion = ?
                 WHERE id = ?', [
        $codigo,
        $denominacion,
        $id,
    ]);

    return redirect('/departamentos');
});

Route::get('/empleados', function() {
    $empleados =  DB::select('SELECT * FROM empleados');
    return view('empleados.index', ['empleados' => $empleados]);
});

Route::get('/empleados/create', function() {
    $empleados =  DB::select('SELECT * FROM empleados');
    return view('empleados.create', ['empleados' => $empleados]);
});

Route::post('/empleados', function(){
    $nombre = request('nombre');
    $numero = request('numero');
    $fechanac = request('fechanac');
    $codpostal = request('codpostal');
    $departamento_id = request('departamento_id');

    DB::insert('INSERT INTO empleados (nombre, numero, fechanac, codpostal, departamento_id) VALUES (?,?,?,?,?)', [
        $nombre,
        $numero,
        $fechanac,
        $codpostal,
        $departamento_id,
    ]);
    return redirect('/empleados');

});

Route::delete('/empleados/{id}', function($id) {
    DB::delete('DELETE FROM empleados WHERE id = ?', [$id]);
    return redirect('/empleados');

});

Route::get('/empleados/{id}/edit', function($id){
    $empleados = DB::select('SELECT * FROM empleados WHERE id = ?', [$id]);
    return view('empleados.edit', [
        'empleado' => $empleados[0],
    ]);
});

Route::put('/empleados/{id}', function($id) {
    $numero = request('numero');
    $nombre = request('nombre');
    $apellidos = request('apellidos');
    $fechanac = request('fechanac');
    $codpostal = request('codpostal');
    $telefono = request('telefono');
    $departamentoId = request('departamento_id');

    $apellidos = $apellidos !== '' ? $apellidos : null;
    $telefono = $telefono !== '' ? $telefono : null;

    DB::update('UPDATE empleados
                SET numero = ?,
                    nombre = ?,
                    apellidos = ?,
                    fechanac = ?,
                    codpostal = ?,
                    telefono = ?,
                    departamento_id = ?
                WHERE id = ?', [
                    $numero,
                    $nombre,
                    $apellidos,
                    $fechanac,
                    $codpostal,
                    $telefono,
                    $departamentoId,
                    $id,
                ]);
    return redirect('/empleados');
});
