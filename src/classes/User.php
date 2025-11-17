<?php

require_once __DIR__ . '/Database.php';

class User {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getPdo();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO users (tenant_id, name, email, password, role, photo, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['tenant_id'] ?? null,
            $data['name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['role'],
            $data['photo'] ?? null,
            $data['status'] ?? 'active'
        ]);
    }

    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        if (isset($data['name'])) {
            $fields[] = "name = ?";
            $values[] = $data['name'];
        }
        if (isset($data['email'])) {
            $fields[] = "email = ?";
            $values[] = $data['email'];
        }
        if (isset($data['password'])) {
            $fields[] = "password = ?";
            $values[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        if (isset($data['photo'])) {
            $fields[] = "photo = ?";
            $values[] = $data['photo'];
        }
        if (isset($data['status'])) {
            $fields[] = "status = ?";
            $values[] = $data['status'];
        }

        $fields[] = "updated_at = datetime('now', 'localtime')";
        $values[] = $id;

        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByEmail($email, $tenantId = null) {
        if ($tenantId) {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ? AND tenant_id = ?");
            $stmt->execute([$email, $tenantId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
        }
        return $stmt->fetch();
    }

    public function getByTenantAndRole($tenantId, $role, $status = 'active') {
        $stmt = $this->pdo->prepare("
            SELECT * FROM users 
            WHERE tenant_id = ? AND role = ? AND status = ?
            ORDER BY name
        ");
        $stmt->execute([$tenantId, $role, $status]);
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function authenticate($email, $password) {
        $user = $this->getByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] !== 'active') {
                return ['success' => false, 'message' => 'Usuário inativo'];
            }
            
            // Verificar se o tenant está ativo (exceto superadmin)
            if ($user['role'] !== 'superadmin' && $user['tenant_id']) {
                $stmt = $this->pdo->prepare("SELECT status FROM tenants WHERE id = ?");
                $stmt->execute([$user['tenant_id']]);
                $tenant = $stmt->fetch();
                
                if (!$tenant || $tenant['status'] !== 'active') {
                    return ['success' => false, 'message' => 'Secretaria inativa'];
                }
            }
            
            return ['success' => true, 'user' => $user];
        }
        
        return ['success' => false, 'message' => 'Credenciais inválidas'];
    }

    public function getAllAdmins() {
        $stmt = $this->pdo->query("
            SELECT u.*, t.name as tenant_name 
            FROM users u
            LEFT JOIN tenants t ON u.tenant_id = t.id
            WHERE u.role = 'admin'
            ORDER BY u.name
        ");
        return $stmt->fetchAll();
    }

    public function countByTenantAndRole($tenantId, $role) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM users 
            WHERE tenant_id = ? AND role = ? AND status = 'active'
        ");
        $stmt->execute([$tenantId, $role]);
        return $stmt->fetchColumn();
    }
}
