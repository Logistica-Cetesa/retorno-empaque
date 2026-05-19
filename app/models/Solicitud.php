<?php
class Solicitud extends Model
{
    protected string $table = 'solicitudes_recoleccion';

    /** Listado completo con joins para logística/admin */
    public function getAllJoined(array $filters = [], ?int $limit = null, ?int $offset = null): array
    {
        $where = '1=1';
        $params = [];

        if (!empty($filters['estado'])) {
            $where .= ' AND s.estado = ?';
            $params[] = $filters['estado'];
        }
        if (!empty($filters['cliente_id'])) {
            $where .= ' AND s.cliente_id = ?';
            $params[] = $filters['cliente_id'];
        }
        if (!empty($filters['fecha_desde'])) {
            $where .= ' AND DATE(s.created_at) >= ?';
            $params[] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $where .= ' AND DATE(s.created_at) <= ?';
            $params[] = $filters['fecha_hasta'];
        }

        $sql = "SELECT s.*,
                    c.razon_social, c.nit, c.email AS cliente_email,
                    o.nombre AS obra_nombre, o.ciudad AS obra_ciudad,
                    o.direccion AS obra_direccion, o.lat, o.lng,
                    p.fecha_programada, p.observaciones AS prog_obs,
                    v.placa AS vehiculo_placa, v.tipo AS vehiculo_tipo,
                    u.nombre AS usuario_nombre
                FROM solicitudes_recoleccion s
                JOIN clientes c ON c.id = s.cliente_id
                JOIN obras    o ON o.id = s.obra_id
                LEFT JOIN usuarios u ON u.id = s.usuario_id
                LEFT JOIN programaciones_recoleccion p ON p.solicitud_id = s.id
                LEFT JOIN vehiculos v ON v.id = p.vehiculo_id
                ORDER BY s.created_at DESC";

        if ($limit !== null) {
            $sql .= " LIMIT " . (int) $limit;
            if ($offset !== null) {
                $sql .= " OFFSET " . (int) $offset;
            }
        }

        return $this->query($sql, $params)->fetchAll();
    }

    /** Cuenta total de solicitudes con filtros */
    public function countAllJoined(array $filters = []): int
    {
        $where = '1=1';
        $params = [];

        if (!empty($filters['estado'])) {
            $where .= ' AND s.estado = ?';
            $params[] = $filters['estado'];
        }
        if (!empty($filters['cliente_id'])) {
            $where .= ' AND s.cliente_id = ?';
            $params[] = $filters['cliente_id'];
        }
        if (!empty($filters['fecha_desde'])) {
            $where .= ' AND DATE(s.created_at) >= ?';
            $params[] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $where .= ' AND DATE(s.created_at) <= ?';
            $params[] = $filters['fecha_hasta'];
        }

        $sql = "SELECT COUNT(*) FROM solicitudes_recoleccion s WHERE $where";
        return (int) $this->query($sql, $params)->fetchColumn();
    }

    /** Solicitudes de un usuario comercial */
    public function getByUsuario(int $usuarioId): array
    {
        $sql = "SELECT s.*,
                    o.nombre AS obra_nombre, o.ciudad AS obra_ciudad,
                    p.fecha_programada, v.placa AS vehiculo_placa, v.tipo AS vehiculo_tipo,
                    u.nombre AS usuario_nombre
                FROM solicitudes_recoleccion s
                JOIN obras o ON o.id = s.obra_id
                LEFT JOIN usuarios u ON u.id = s.usuario_id
                LEFT JOIN programaciones_recoleccion p ON p.solicitud_id = s.id
                LEFT JOIN vehiculos v ON v.id = p.vehiculo_id
                WHERE s.usuario_id = ?
                ORDER BY s.created_at DESC";
        return $this->query($sql, [$usuarioId])->fetchAll();
    }

    /** Una solicitud con todo el detalle */
    public function getDetailById(int $id): ?array
    {
        $sql = "SELECT s.*,
                    c.razon_social, c.nit, c.email AS cliente_email,
                    o.nombre AS obra_nombre, o.ciudad AS obra_ciudad,
                    o.direccion AS obra_direccion, o.lat, o.lng,
                    p.fecha_programada, p.observaciones AS prog_obs, p.id AS prog_id,
                    v.placa AS vehiculo_placa, v.tipo AS vehiculo_tipo,
                    u.nombre AS usuario_nombre
                FROM solicitudes_recoleccion s
                JOIN clientes c ON c.id = s.cliente_id
                JOIN obras    o ON o.id = s.obra_id
                LEFT JOIN usuarios u ON u.id = s.usuario_id
                LEFT JOIN programaciones_recoleccion p ON p.solicitud_id = s.id
                LEFT JOIN vehiculos v ON v.id = p.vehiculo_id
                WHERE s.id = ?";
        $row = $this->query($sql, [$id])->fetch();
        return $row ?: null;
    }

    /** Para el mapa: trae coordenadas */
    public function getForMap(array $filters = []): array
    {
        $where = 'o.lat IS NOT NULL AND o.lng IS NOT NULL';
        $params = [];
        if (!empty($filters['estado'])) {
            $where .= ' AND s.estado = ?';
            $params[] = $filters['estado'];
        }
        $sql = "SELECT s.id, s.estado, s.cantidad_sacos, s.ventana_inicio, s.ventana_fin, s.peso_kg, s.volumen_m3,
                    o.nombre AS obra_nombre, o.ciudad, o.lat, o.lng,
                    c.razon_social
                FROM solicitudes_recoleccion s
                JOIN obras o ON o.id = s.obra_id
                JOIN clientes c ON c.id = s.cliente_id
                WHERE $where";
        return $this->query($sql, $params)->fetchAll();
    }

    public function getStatsByEstado(array $filters = []): array
    {
        $where = '1=1';
        $params = [];

        if (!empty($filters['cliente_id'])) {
            $where .= ' AND cliente_id = ?';
            $params[] = $filters['cliente_id'];
        }
        if (!empty($filters['fecha_desde'])) {
            $where .= ' AND DATE(created_at) >= ?';
            $params[] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $where .= ' AND DATE(created_at) <= ?';
            $params[] = $filters['fecha_hasta'];
        }

        $sql = "SELECT estado, COUNT(*) as total FROM solicitudes_recoleccion WHERE $where GROUP BY estado";
        $rows = $this->query($sql, $params)->fetchAll();

        $stats = [];
        foreach ($rows as $row) {
            $stats[$row['estado']] = (int) $row['total'];
        }
        return $stats;
    }

    public function changeEstado(int $id, string $estado): bool
    {
        $allowed = ['PENDIENTE', 'PROGRAMADA', 'RECOLECTADA', 'CANCELADA'];
        if (!in_array($estado, $allowed))
            return false;
        return $this->update($id, ['estado' => $estado]);
    }
}
