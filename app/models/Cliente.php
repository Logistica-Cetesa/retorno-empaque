<?php
class Cliente extends Model
{
    protected string $table = 'clientes';

    public function findByNit(string $nit): ?array
    {
        return $this->findOne('nit = ?', [$nit]);
    }

    public function getAllActivos(): array
    {
        return $this->findAll('activo = 1', [], 'razon_social ASC');
    }
}
