<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get("/saludo", function (){
    return ["saludos del moico el sucha (routes/web.php)" ]; 
});

Route::get("/nombre", function (){
    return [" marvin", "moico","(routes/web.php)"]; 
});


Route::get("/nombre/{nom}", function ($nombre){
    return $nombre; 
});



Route::get("/nombre/{nom}/edad/{ed}", function ($nombre, $edad){
    return "mi nombre es:" .$nombre. "mi edad:".$edad;
});


Route::get("/persona/{nom}/edad/{ed}", function ($nombre, $edad){
    return [

    "nombre"=> $nombre,
    "edad" => $edad
    ];
}); 



Route::get("/amigos", function (){
    
$amigos = [
    ["nombre" => "cristhian", "direccion" => "Calle Colombia 848"],
    ["nombre" => "marvin", "direccion" => "Calle avion 848"],
    ["nombre" => "josue", "direccion" => "Calle zona cuchillo 848"],
    ["nombre" => "alvaro", "direccion" => "Calle las locas 848"]
];


 return $amigos;

}); 
