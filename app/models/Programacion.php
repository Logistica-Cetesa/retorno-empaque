<?php
class Programacion extends Model
{
    protected string $table = 'programaciones_recoleccion';

    public function findBySolicitud(int $solicitudId): ?array
    {
        return $this->findOne('solicitud_id = ?', [$solicitudId]);
    }

    public function upsert(int $solicitudId, int $vehiculoId, string $fecha, string $obs, int $usuarioId): int
    {
        $existing = $this->findBySolicitud($solicitudId);
        if ($existing) {
            $this->update($existing['id'], [
                'vehiculo_id' => $vehiculoId,
                'fecha_programada' => $fecha,
                'observaciones' => $obs,
                'usuario_programa' => $usuarioId,
            ]);
            return $existing['id'];
        }
        return $this->insert([
            'solicitud_id' => $solicitudId,
            'vehiculo_id' => $vehiculoId,
            'fecha_programada' => $fecha,
            'observaciones' => $obs,
            'usuario_programa' => $usuarioId,
        ]);
    }
}
