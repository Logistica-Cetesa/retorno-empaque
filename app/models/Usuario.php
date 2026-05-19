<?php
class Usuario extends Model
{
    protected string $table = 'usuarios';

    public function findByEmail(string $email): ?array
    {
        return $this->findOne('email = ?', [$email]);
    }

    public function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }

    public function createUser(array $data): int
    {
        $data['password_hash'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        unset($data['password']);
        return $this->insert($data);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        return $this->update($id, ['password_hash' => password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12])]);
    }

    public function updateProfile(int $id, array $data): bool
    {
        $allowed = array_intersect_key($data, array_flip(['nombre', 'foto']));
        return !empty($allowed) && $this->update($id, $allowed);
    }

    public function getAllWithCliente(): array
    {
        return $this->query(
            "SELECT u.*, c.razon_social FROM usuarios u
             LEFT JOIN clientes c ON c.id = u.cliente_id
             ORDER BY u.nombre"
        )->fetchAll();
    }
}
