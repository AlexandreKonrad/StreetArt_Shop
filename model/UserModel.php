<?php

class UserModel extends Model
{
    public function findByEmail(string $email): ?UserDTO
    {
        $stmt = $this->db->prepare("SELECT * FROM user WHERE email = :email LIMIT 1");

        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();

        return $row ? UserDTO::fromDatabase($row) : null;
    }

    public function create(UserDTO $user): bool
    {
        $sql = "INSERT INTO user
                    (name, email, password, avatar_path, role, accept_terms) 
                VALUES
                    (:name, :email, :password, :avatar_path, :role, :accept_terms)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'         => $user->userName,
            ':email'        => $user->userEmail,
            ':password'     => password_hash($user->userPassword, PASSWORD_DEFAULT),
            ':avatar_path'  => $user->userAvatar,
            ':role'         => $user->userRole->value,
            ':accept_terms' => $user->userAcceptTerms
        ]);
    }

    public function saveRecoveryToken(string $email, string $token, string $expiresAt): bool
    {
        $sql = "UPDATE user SET token_recovery = :token, token_expires_at = :expires WHERE email = :email";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':token'   => $token,
            ':expires' => $expiresAt,
            ':email'   => $email
        ]);
    }

    public function resetPasswordByToken(string $token, string $newPassword): bool
    {
        $sql = "SELECT id_user FROM user 
                WHERE token_recovery = :token AND token_expires_at >= NOW() LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':token' => $token]);
        $row = $stmt->fetch();

        if (!$row) return false;

        $update = $this->db->prepare("UPDATE user 
            SET password = :password, token_recovery = NULL, token_expires_at = NULL, updated_at = NOW() 
            WHERE id_user = :id");

        return $update->execute([
            ':password' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':id'       => $row['id_user']
        ]);
    }
}