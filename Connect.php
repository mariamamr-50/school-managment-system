<?php

/**
 * Single point of database access (SRS 2.5).
 * Every query uses prepared statements (SEC-2). Table and column names are
 * checked against a whitelist, so request data can never choose them.
 */
class Connect
{
    private const host_name = '';          // empty = localhost
    private const user_name = 'root';
    private const password  = '';
    private const db        = 'school_managment';

    /** Columns that may be written for each table. */
    private const SCHEMA = [
        'users'        => ['user_name', 'email', 'password'],
        'student_info' => ['first_name', 'last_name', 'email', 'age', 'user_id'],
        'teachers'     => ['first_name', 'second_name', 'email'],
        'classroom'    => ['class_name', 'capacity', 'subject'],
        'staff'        => ['first_name', 'last_name', 'email', 'phone', 'position', 'department', 'hire_date', 'status'],
    ];

    private $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @mysqli_connect(self::host_name, self::user_name, self::password, self::db);
        if ($this->conn) {
            $this->conn->set_charset('utf8mb4');
        }
    }

    public function isConnected(): bool
    {
        return (bool) $this->conn;
    }

    private function columns(string $table): array
    {
        if (!isset(self::SCHEMA[$table])) {
            throw new InvalidArgumentException("Unknown table: $table");
        }
        return self::SCHEMA[$table];
    }

    /** Keep only the columns that belong to the table. */
    private function filter(array $data, string $table): array
    {
        return array_intersect_key($data, array_flip($this->columns($table)));
    }

    /** Run a prepared statement; returns the statement, or null on failure. */
    private function run(string $sql, array $params = []): ?mysqli_stmt
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return null;
        }
        if ($params) {
            $stmt->bind_param(str_repeat('s', count($params)), ...array_values($params));
        }
        return $stmt->execute() ? $stmt : null;
    }

    private function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->run($sql, $params);
        if (!$stmt) {
            return [];
        }
        $res = $stmt->get_result();
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insert(array $post, string $tablename): bool
    {
        $data = $this->filter($post, $tablename);
        if (!$data) {
            return false;
        }
        $cols = implode(',', array_map(fn($c) => "`$c`", array_keys($data)));
        $marks = implode(',', array_fill(0, count($data), '?'));
        return (bool) $this->run("INSERT INTO `$tablename` ($cols) VALUES ($marks)", $data);
    }

    public function select(string $tablename, string $orderBy = 'id'): array
    {
        $this->columns($tablename);
        $order = in_array($orderBy, array_merge(['id'], self::SCHEMA[$tablename]), true) ? $orderBy : 'id';
        return $this->fetchAll("SELECT * FROM `$tablename` ORDER BY `$order`");
    }

    public function selectone(string $tablename, $id): array
    {
        $this->columns($tablename);
        return $this->fetchAll("SELECT * FROM `$tablename` WHERE id = ? LIMIT 1", [(int) $id])[0] ?? [];
    }

    public function count(string $tablename): int
    {
        $this->columns($tablename);
        return (int) ($this->fetchAll("SELECT COUNT(*) AS n FROM `$tablename`")[0]['n'] ?? 0);
    }

    /** True when a row with this value already exists (optionally ignoring one id). */
    public function exists(string $tablename, string $column, $value, int $exceptId = 0): bool
    {
        if (!in_array($column, $this->columns($tablename), true)) {
            return false;
        }
        return (bool) $this->fetchAll("SELECT id FROM `$tablename` WHERE `$column` = ? AND id <> ? LIMIT 1", [$value, $exceptId]);
    }

    /**
     * Check credentials. Passwords are stored hashed (SEC-1). Accounts created
     * before hashing existed are accepted once and upgraded to a hash.
     */
    public function login(string $userName, string $password): array
    {
        foreach ($this->fetchAll("SELECT * FROM users WHERE user_name = ?", [$userName]) as $user) {
            $stored = $user['password'];
            $info = password_get_info($stored);
            if ($info['algo'] !== null && $info['algo'] !== 0) {
                if (!password_verify($password, $stored)) {
                    continue;
                }
                if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                    $this->update(['password' => password_hash($password, PASSWORD_DEFAULT)], 'users', $user['id']);
                }
            } elseif (hash_equals($stored, $password)) {
                $this->update(['password' => password_hash($password, PASSWORD_DEFAULT)], 'users', $user['id']);
            } else {
                continue;
            }
            unset($user['password']);
            return $user;
        }
        return [];
    }

    public function delete(string $tablename, $id): bool
    {
        $this->columns($tablename);
        $stmt = $this->run("DELETE FROM `$tablename` WHERE id = ?", [(int) $id]);
        return $stmt !== null && $stmt->affected_rows > 0;
    }

    public function update(array $post, string $tablename, $id): bool
    {
        $data = $this->filter($post, $tablename);
        if (!$data) {
            return false;
        }
        $set = implode(',', array_map(fn($c) => "`$c` = ?", array_keys($data)));
        return (bool) $this->run("UPDATE `$tablename` SET $set WHERE id = ?", array_merge(array_values($data), [(int) $id]));
    }
}
