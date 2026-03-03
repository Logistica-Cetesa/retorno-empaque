<?php
class Vehiculo extends Model
{
    protected string $table = 'vehiculos';

    public function getAllActivos(): array
    {
        return $this->findAll('activo = 1', [], 'placa ASC');
    }
}
