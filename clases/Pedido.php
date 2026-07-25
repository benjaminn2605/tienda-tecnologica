<?php
class Pedido
{
    public function __construct(
        private string $descripcionPedido,
        private string $tipoPedido,
        private string $producto,
        private int $unidades,
        private string $observaciones
    ) {
    }

    public function mostrarPedido(): string
    {
        return "
            <div class='mensaje exito'>
                <h2>Pedido especial registrado</h2>
                <p><strong>Descripción:</strong> {$this->descripcionPedido}</p>
                <p><strong>Tipo:</strong> {$this->tipoPedido}</p>
                <p><strong>Producto:</strong> {$this->producto}</p>
                <p><strong>Unidades:</strong> {$this->unidades}</p>
                <p><strong>Observaciones:</strong> {$this->observaciones}</p>
            </div>
        ";
    }

    public function buscarPorProducto(string $productoBuscado): string
    {
        if (strcasecmp($this->producto, $productoBuscado) === 0) {
            return $this->mostrarPedido();
        }

        return "<p class='mensaje error'>No se encontraron pedidos para el producto ingresado.</p>";
    }

    public function calcularTotalReferencial(): int
    {
        return $this->unidades * 10000;
    }

    public function obtenerProducto(): string
    {
        return $this->producto;
    }
}
