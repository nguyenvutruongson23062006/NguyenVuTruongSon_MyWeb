<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseDAO.php';
require_once __DIR__ . '/../models/User.php';

class UserDAO extends BaseDAO
{
    private const COLUMNS = 'id, fullname, username, email, phone, address,
                             avatar, role, status, created_at, updated_at';

    /** @return User[] */
    public function getAll(): array
    {
        $rows = $this->run('SELECT ' . self::COLUMNS . ' FROM users ORDER BY id DESC')->fetchAll();
        return array_map(fn(array $row): User => $this->map($row), $rows);
    }

    public function getById(int $id): ?User
    {
        $row = $this->findRow('SELECT ' . self::COLUMNS . ' FROM users WHERE id = :id', ['id' => $id]);
        return $row === null ? null : $this->map($row);
    }

    public function insert(User $user, string $password): bool
    {
        $parameters = $this->parameters($user);
        $parameters['passwordHash'] = password_hash($password, PASSWORD_DEFAULT);
        $this->run(
            'INSERT INTO users (fullname, username, email, phone, address, avatar, role, status, password_hash)
             VALUES (:fullName, :username, :email, :phone, :address, :avatar, :role, :status, :passwordHash)',
            $parameters
        );
        $user->id = (int) $this->connection->lastInsertId();
        return true;
    }

    public function update(User $user): bool
    {
        if ($user->id === null) {
            return false;
        }
        $parameters = $this->parameters($user);
        $parameters['id'] = $user->id;
        $this->run(
            'UPDATE users SET fullname = :fullName, username = :username, email = :email,
             phone = :phone, address = :address, avatar = :avatar, role = :role,
             status = :status WHERE id = :id',
            $parameters
        );
        return true;
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        return $this->run(
            'UPDATE users SET password_hash = :passwordHash WHERE id = :id',
            [
                'passwordHash' => password_hash($newPassword, PASSWORD_DEFAULT),
                'id' => $id,
            ]
        )->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM users WHERE id = :id', ['id' => $id])->rowCount() > 0;
    }

    private function parameters(User $user): array
    {
        return [
            'fullName' => $user->fullName,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'avatar' => $user->avatar,
            'role' => $user->role,
            'status' => $user->status,
        ];
    }

    private function map(array $row): User
    {
        $user = new User($row['fullname'], $row['username'], $row['email']);
        $user->id = (int) $row['id'];
        $user->phone = $row['phone'];
        $user->address = $row['address'];
        $user->avatar = $row['avatar'];
        $user->role = $row['role'];
        $user->status = (int) $row['status'];
        $user->createdAt = $row['created_at'];
        $user->updatedAt = $row['updated_at'];
        return $user;
    }
}
