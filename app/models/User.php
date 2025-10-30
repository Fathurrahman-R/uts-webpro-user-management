<?php

require_once __DIR__ . '/../core/Database.php';

class User extends Database
{

    public function all()
    {
        return $this->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        return $this->query("SELECT * FROM users WHERE id=?", [$id])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByUsername($username)
    {
        return $this->query("SELECT * FROM users WHERE username= ? ", [$username])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        return $this->query("INSERT INTO users (username, password, fullname, role)
        VALUES (?, ?, ?, ?)", [$data['username'], $data['password'], $data['fullname'], $data['role']]);
    }

    public function update($id, $data)
    {
        return $this->query("UPDATE users SET username = ?, password = ?, fullname = ?, role = ?
        WHERE id = ?", [$data['username'], $data['password'], $data['fullname'], $data['role'], $id]);
    }

    public function delete($id)
    {
        return $this->query("DELETE FROM users WHERE id = ?", [$id]);
    }

    public function register($data)
    {
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $token = bin2hex(random_bytes(16));
        $this->query("INSERT INTO users (username, password, fullname, role, token)
        VALUES (?, ?, ?, ?, ?)", [$data['username'], $hash, $data['fullname'], $data['role'], $token]);
        return $token;
    }

    public function activate($token)
    {
        return $this->query("UPDATE users SET status = 'ACTIVE', token = NULL WHERE token = ?", [$token])->rowCount();
    }

    public function createResetToken($username)
    {
        $token = bin2hex(random_bytes(16));
        $exp = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $this->query("UPDATE users SET token = ?, exp_token = ?
            WHERE username = ?", [$token, $exp, $username]);
        return $token;
    }

    public function findByResetToken($token)
    {
        return $this->query("SELECT * FROM users WHERE token = ? AND exp_token > NOW()", [$token])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function resetPassword($id, $pass)
    {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        return $this->query("UPDATE users SET password = ?, token = null, exp_token = null WHERE id = ?", [$hash, $id])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updatePassword($id, $newPassword)
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->query("UPDATE users SET password = ? WHERE id = ?", [$hash, $id]);
    }
}
