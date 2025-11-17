<?php

require_once __DIR__ . '/Database.php';

class Tenant {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getPdo();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO tenants (name, subdomain, logo, primary_color, secondary_color, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['name'],
            $data['subdomain'] ?? null,
            $data['logo'] ?? null,
            $data['primary_color'] ?? '#3B82F6',
            $data['secondary_color'] ?? '#10B981',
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
        if (isset($data['subdomain'])) {
            $fields[] = "subdomain = ?";
            $values[] = $data['subdomain'];
        }
        if (isset($data['logo'])) {
            $fields[] = "logo = ?";
            $values[] = $data['logo'];
        }
        if (isset($data['primary_color'])) {
            $fields[] = "primary_color = ?";
            $values[] = $data['primary_color'];
        }
        if (isset($data['secondary_color'])) {
            $fields[] = "secondary_color = ?";
            $values[] = $data['secondary_color'];
        }
        if (isset($data['status'])) {
            $fields[] = "status = ?";
            $values[] = $data['status'];
        }

        $fields[] = "updated_at = datetime('now', 'localtime')";
        $values[] = $id;

        $sql = "UPDATE tenants SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM tenants WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAll($status = null) {
        if ($status) {
            $stmt = $this->pdo->prepare("SELECT * FROM tenants WHERE status = ? ORDER BY name");
            $stmt->execute([$status]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM tenants ORDER BY name");
        }
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tenants WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getStats($tenantId) {
        $stats = [];
        
        // Total de professores
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM users WHERE tenant_id = ? AND role = 'professor' AND status = 'active'");
        $stmt->execute([$tenantId]);
        $stats['professors'] = $stmt->fetchColumn();
        
        // Total de alunos
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM users WHERE tenant_id = ? AND role = 'aluno' AND status = 'active'");
        $stmt->execute([$tenantId]);
        $stats['students'] = $stmt->fetchColumn();
        
        // Total de modalidades
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM sports WHERE tenant_id = ?");
        $stmt->execute([$tenantId]);
        $stats['sports'] = $stmt->fetchColumn();
        
        // Total de grupos
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM groups WHERE tenant_id = ?");
        $stmt->execute([$tenantId]);
        $stats['groups'] = $stmt->fetchColumn();
        
        return $stats;
    }
}
