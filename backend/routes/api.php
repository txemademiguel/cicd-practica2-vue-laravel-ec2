<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/productos', function () {
    try {
        $productos = DB::table('productos')->get();
        return response()->json($productos);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Error de conexión a la BBDD: ' . $e->getMessage()], 500);
    }
});
