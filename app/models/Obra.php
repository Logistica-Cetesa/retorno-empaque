<?php
class Obra extends Model
{
    protected string $table = 'obras';

    public function findByCliente(int $clienteId): array
    {
        return $this->findAll('cliente_id = ? AND activa = 1', [$clienteId], 'nombre ASC');
    }

    public function getAllWithCliente(): array
    {
        return $this->query(
            "SELECT o.*, c.razon_social, c.nit
             FROM obras o
             JOIN clientes c ON c.id = o.cliente_id
             ORDER BY c.razon_social, o.nombre"
        )->fetchAll();
    }

    public function getWithCoords(): array
    {
        return $this->query(
            "SELECT o.*, c.razon_social
             FROM obras o
             JOIN clientes c ON c.id = o.cliente_id
             WHERE o.lat IS NOT NULL AND o.lng IS NOT NULL AND o.activa = 1"
        )->fetchAll();
    }
}
