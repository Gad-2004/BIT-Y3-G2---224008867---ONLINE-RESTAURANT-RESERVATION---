<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/db_connection.php';

/** User database operations. */
final class UserModel
{
    public function __construct(private PDO $pdo) {}
    public function create(string $username, string $email, string $password, string $role = 'customer'): int
    {
        if (!in_array($role, ['admin', 'manager', 'staff', 'customer'], true)) throw new InvalidArgumentException('Invalid user role.');
        $statement = $this->pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)');
        $statement->execute(['username'=>$username, 'email'=>$email, 'password_hash'=>password_hash($password, PASSWORD_DEFAULT), 'role'=>$role]);
        return (int)$this->pdo->lastInsertId();
    }
    public function findByEmail(string $email): ?array
    {
        $statement=$this->pdo->prepare('SELECT user_id, username, email, password_hash, role FROM users WHERE email=:email LIMIT 1');
        $statement->execute(['email'=>trim($email)]); $row=$statement->fetch(); return $row ?: null;
    }

    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) return null;
        unset($user['password_hash']);
        return $user;
    }
}
