<?php

function diferenciaStock($actual, $minimo) // Calcula la diferencia entre stocks
{
    return $actual - $minimo;
}

function claseColor($diferencia)  // Devuelve una clase Bootstrap según la diferencia de stock
{
    if ($diferencia <= 10) {
        return "danger";  
    }

    if ($diferencia < 30) {
        return "warning";   
    }

    return "success"; // Si es igual o mayor a 30
}

function disponibleWeb($diferencia) // Verifica si está disponible para venderse por web
{
    return $diferencia > 10;
}

function iconoWeb($diferencia) // Devuelve el icono correspondiente de la función anterior
{
    if (disponibleWeb($diferencia)) {
        return "bi bi-cart4";
    }

    return "bi bi-cart-x-fill";
}

function textoWeb($diferencia) // Tooltip que aparece al pasar el mouse
{
    if (disponibleWeb($diferencia)) {
        return "Se permite venta web";
    }

    return "No se permite venta web";
}

function totalMonetario($stock, $precio) // Calcula el valor total 
{
    return $stock * $precio;
}

function convertirMoneda($precio, $moneda, $cotizacion) // Convierte dólares a pesos
{
    if ($moneda == "pesos") {  // Si la moneda es peso
        return $precio * $cotizacion; // Multiplica por cotización
    }

    return $precio;    // Si no, devuelve el precio normal
}

function simboloMoneda($moneda) // Devuelve símbolo de moneda
{
    if ($moneda == "pesos") { //Si la moneda es peso
        return "$"; // Devuelve $
    }

    return "USD"; // Si no, devuelve USD
}
?>