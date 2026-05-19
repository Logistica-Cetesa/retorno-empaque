<?php
class UnidadOperativa extends Model
{
    protected string $table = 'unidades_operativas';

    public function getAllActivas(): array
    {
        return $this->findAll('activo = 1', [], 'nombre ASC');
    }

    public function findByCodigo(string $codigo): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE codigo = ?";
        $row = $this->query($sql, [$codigo])->fetch();
        return $row ?: null;
    }
}
