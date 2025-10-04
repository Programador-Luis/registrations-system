<?php

declare(strict_types=1);

/**
 * User Model
 * 
 * Handles user authentication and user data management
 */
class User extends Model
{
    protected string $table = 'users';

    /**
     * Find user by email
     *
     * @param string $email
     * @return array|null
     */
    public function findByEmail(string $email): ?array
    {
        return $this->first('email', $email);
    }

    /**
     * Find user by ID
     * 
     * @param int $id
     * @return array|null
     */
    public function findById(int $id): ?array
    {
        return $this->find($id);
    }

    /**
     * Create a new user
     * 
     * @param array $data
     * @return int User ID
     */
    public function createUser(array $data): int
    {
        // Hash password if provided
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        return $this->create($data);
    }

    /**
     * Update user's last login timestamp
     * 
     * @param int $id
     * @return void
     */
    public function updateLastLogin(int $id): void
    {
        $this->update($id, [
            'last_login_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Check if email or CI already exists
     * 
     * @param string $email
     * @param string $ci
     * @param int|null $exceptId Exclude this user ID from check (for updates)
     * @return bool
     */
    public function existsByEmailOrCi(string $email, string $ci, ?int $exceptId = null): bool
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE (email = :email OR ci = :ci)";
        
        $params = ['email' => $email, 'ci' => $ci];

        if ($exceptId !== null) {
            $sql .= " AND id != :exceptId";
            $params['exceptId'] = $exceptId;
        }

        $result = $this->db->query($sql, $params)->fetch();
        
        return $result && $result['count'] > 0;
    }

    /**
     * Get all active users
     *
     * @return array
     */
    public function getActiveUsers(): array
    {
        return $this->where('status', 'active');
    }

    /**
     * Get users by role
     *
     * @param string $role
     * @return array
     */
    public function getUsersByRole(string $role): array
    {
        return $this->where('role', $role);
    }

    /**
     * Update user status
     * 
     * @param int $id
     * @param string $status 'active' or 'inactive'
     * @return bool
     */
    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['active', 'inactive'])) {
            return false;
        }

        return $this->update($id, ['status' => $status]) > 0;
    }

    /**
     * Update user password
     * 
     * @param int $id
     * @param string $newPassword
     * @return bool
     */
    public function updatePassword(int $id, string $newPassword): bool
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->update($id, ['password' => $hashedPassword]) > 0;
    }

    /**
     * Verify user password
     * 
     * @param string $plainPassword
     * @param string $hashedPassword
     * @return bool
     */
    public function verifyPassword(string $plainPassword, string $hashedPassword): bool
    {
        return password_verify($plainPassword, $hashedPassword);
    }
}

