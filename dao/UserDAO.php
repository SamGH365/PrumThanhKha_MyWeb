<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM users ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $users = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $users[] = $this->mapRowToUser($row);
        }

        return $users;
    }

    public function getById(int $id): ?User
    {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            "id" => $id,
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return $this->mapRowToUser($row);
    }

    public function findByUsername(string $username): ?User
    {
        $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            "username" => $username,
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return $this->mapRowToUser($row);
    }

    public function insert(User $user): bool
    {
        $passwordHash = $this->hashIfNeeded((string)$user->passwordHash);

        $sql = "INSERT INTO users (
                    fullname, username, email, password_hash,
                    phone, address, avatar, role, status
                ) VALUES (
                    :fullname, :username, :email, :password_hash,
                    :phone, :address, :avatar, :role, :status
                )";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "password_hash" => $passwordHash,
            "phone" => $user->phone,
            "address" => $user->address,
            "avatar" => $user->avatar,
            "role" => $user->role,
            "status" => $user->status,
        ]);
    }

    public function update(User $user): bool
    {
        if ($user->id === null || $user->id <= 0) {
            return false;
        }

        if ($user->passwordHash !== null && $user->passwordHash !== "") {
            $sql = "UPDATE users
                    SET fullname = :fullname,
                        username = :username,
                        email = :email,
                        password_hash = :password_hash,
                        phone = :phone,
                        address = :address,
                        avatar = :avatar,
                        role = :role,
                        status = :status
                    WHERE id = :id";
            $stmt = $this->conn->prepare($sql);

            return $stmt->execute([
                "id" => $user->id,
                "fullname" => $user->fullname,
                "username" => $user->username,
                "email" => $user->email,
                "password_hash" => $this->hashIfNeeded($user->passwordHash),
                "phone" => $user->phone,
                "address" => $user->address,
                "avatar" => $user->avatar,
                "role" => $user->role,
                "status" => $user->status,
            ]);
        }

        $sql = "UPDATE users
                SET fullname = :fullname,
                    username = :username,
                    email = :email,
                    phone = :phone,
                    address = :address,
                    avatar = :avatar,
                    role = :role,
                    status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "id" => $user->id,
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "phone" => $user->phone,
            "address" => $user->address,
            "avatar" => $user->avatar,
            "role" => $user->role,
            "status" => $user->status,
        ]);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        $sql = "UPDATE users SET password_hash = :password_hash WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            "id" => $id,
            "password_hash" => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            "id" => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    private function hashIfNeeded(string $password): string
    {
        $info = password_get_info($password);
        if (!empty($info["algo"])) {
            return $password;
        }

        return password_hash($password, PASSWORD_DEFAULT);
    }

    private function mapRowToUser(array $row): User
    {
        $user = new User($row["username"], $row["email"]);
        $user->id = (int)$row["id"];
        $user->fullname = $row["fullname"] ?? "";
        $user->passwordHash = $row["password_hash"] ?? null;
        $user->phone = $row["phone"] ?? null;
        $user->address = $row["address"] ?? null;
        $user->avatar = $row["avatar"] ?? null;
        $user->role = $row["role"] ?? "customer";
        $user->status = (int)($row["status"] ?? 1);
        $user->createdAt = $row["created_at"] ?? null;
        $user->updatedAt = $row["updated_at"] ?? null;

        return $user;
    }
}