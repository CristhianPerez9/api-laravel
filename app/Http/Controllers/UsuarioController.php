<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mockery\Generator\StringManipulation\Pass\Pass;

class UsuarioController extends Controller
{
    public   function funlistar(){
    $usuarios = DB::select("SELECT * from users");

    return $usuarios;

    }
public function funGuardar (request $request){
    $nombre = $request->name;
    $correo = $request->email;
    $pass = $request->password;
    
    DB::insert("INSERT INTO users (name, email , password) values ('$nombre','$correo', '$pass')");
    return ["mensaje" => "Usuario registrado" ];

    }

public function funMostrar($id){
    $usuario = DB::select("SELECT * from users where id=?",[$id]);
    if(!$usuario){
        return response()->json(["mensaje" => "usuario no encontrado"],404);
    } 

    return response()->json($usuario, 200);

}
public function funModificar ($id ,request $request){

 $nombre = $request->name;
    $correo = $request->email;
    $pass = $request->password?$request->password:null; 

DB::update("UPDATE users SET name = ?, email =?, password=? where id=?", [$nombre, $correo, $pass, $id]);
return response()->json(["mensaje" => "usuario actualizado"],201);

}

public function funEliminar ($id){
DB:: delete("DELETE FROM users where id=?", [$id]);
return response()->json(["mensaje" => "usuario eliminado"],200);
}
}
 