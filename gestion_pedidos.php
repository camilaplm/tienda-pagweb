<?php
// Módulo de gestión de pedidos
function calcularTotalPedido($precioUnitario, $cantidad, $stockDisponible) {
    if ($cantidad > $stockDisponible) {
        return "Error: Stock insuficiente para procesar el pedido.";
    }
    $total = $precioUnitario * $cantidad;
    return $total;
}
?>
