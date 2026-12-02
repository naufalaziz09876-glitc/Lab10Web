<?php
class Database
{
    protected $conn;

    // Whitelist tabel: identifier tidak bisa diparameterisasi pada prepared statement
    private $allowedTables = ["users", "artikel", "kategori"];

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    /* ---------- helper internal ---------- */

    private function table($name)
    {
        if (!in_array($name, $this->allowedTables, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        return "`" . $name . "`";
    }

    private function column($name)
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Nama kolom tidak valid.");
        }
        return "`" . $name . "`";
    }

    private function run($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log($this->conn->error);
            throw new RuntimeException("Query gagal disiapkan.");
        }
        if ($params) {
            $types = "";
            foreach ($params as $p) {
                $types .= is_int($p) ? "i" : (is_float($p) ? "d" : "s");
            }
            $stmt->bind_param($types, ...$params);
        }
        if (!$stmt->execute()) {
            error_log($stmt->error);
            return false;
        }
        return $stmt;
    }

    /* ---------- operasi umum ---------- */

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAll($table, $order = "id DESC")
    {
        $t = $this->table($table);
        if (!preg_match('/^[a-z_]+( (ASC|DESC))?$/i', $order)) { $order = "id DESC"; }
        $result = $this->conn->query("SELECT * FROM $t ORDER BY $order");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function find($table, $id)
    {
        $t = $this->table($table);
        $stmt = $this->run("SELECT * FROM $t WHERE id = ?", [(int)$id]);
        if (!$stmt) return null;
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function insert($table, array $data)
    {
        $t = $this->table($table);
        $cols = array_map([$this, "column"], array_keys($data));
        $marks = implode(",", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO $t (" . implode(",", $cols) . ") VALUES ($marks)";
        return $this->run($sql, array_values($data)) !== false;
    }

    public function update($table, $id, array $data)
    {
        $t = $this->table($table);
        $set = implode(",", array_map(function ($c) {
            return $this->column($c) . " = ?";
        }, array_keys($data)));
        $params = array_values($data);
        $params[] = (int)$id;
        return $this->run("UPDATE $t SET $set WHERE id = ?", $params) !== false;
    }

    public function delete($table, $id)
    {
        $t = $this->table($table);
        return $this->run("DELETE FROM $t WHERE id = ?", [(int)$id]) !== false;
    }

    public function getArtikel()
    {
        $sql = "SELECT a.*, k.nama AS kategori_nama
                FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
                ORDER BY a.id DESC";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    /* ---------- method khusus tabel users (Latihan 3) ---------- */

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertUser($nama, $email)
    {
        return $this->run(
            "INSERT INTO users (nama, email) VALUES (?, ?)", [$nama, $email]
        ) !== false;
    }

    public function deleteUser($id)
    {
        return $this->run("DELETE FROM users WHERE id = ?", [(int)$id]) !== false;
    }

    public function close()
    {
        $this->conn->close();
    }
}
