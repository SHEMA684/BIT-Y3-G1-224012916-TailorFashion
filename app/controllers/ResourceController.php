<?php
declare(strict_types=1);

/** Generic CRUD controller driven by app/resources.php */
class ResourceController {
    public function __construct(private string $key, private array $cfg) {
        if (!empty($cfg['admin_only'])) { require_admin(); }
    }

    private function rows(string $q): array {
        $sql = $this->cfg['sql']; $params = [];
        if ($q !== '') {
            $like = array_map(fn($c) => "$c LIKE ?", $this->cfg['search']);
            $sql .= ' WHERE (' . implode(' OR ', $like) . ')';
            $params = array_fill(0, count($like), '%' . $q . '%');
        }
        $sql .= ' ORDER BY ' . $this->cfg['order'];
        $st = db()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    private function uploadDir(): string { return APP . '/../public/uploads'; }
    private function removeFile(string $name): void {
        $path = $this->uploadDir() . '/' . basename($name);
        if (is_file($path)) { @unlink($path); }
    }

    public function index(int $id = 0): void {
        $q = trim((string)($_GET['q'] ?? ''));
        view('resource/list', ['key' => $this->key, 'cfg' => $this->cfg, 'rows' => $this->rows($q), 'q' => $q, 'title' => $this->cfg['title']]);
    }

    /** JSON API: index.php?r=api/orders&q=gown */
    public function api(int $id = 0): void {
        header('Content-Type: application/json; charset=utf-8');
        $q = trim((string)($_GET['q'] ?? ''));
        $data = [];
        foreach ($this->rows(mb_substr($q, 0, 100)) as $r) {
            $row = ['id' => (int)reset($r)];
            foreach (array_keys($this->cfg['columns']) as $c) { $row[$c] = $r[$c]; }
            $data[] = $row;
        }
        echo json_encode(['count' => count($data), 'is_admin' => is_admin(), 'data' => $data], JSON_UNESCAPED_UNICODE);
    }

    private function options(array $f): array {
        $o = $f['options'];
        return db()->query("SELECT {$o['value']} AS v, {$o['label']} AS l FROM {$o['table']} ORDER BY l")->fetchAll();
    }

    private function form(array $values, array $errors, ?int $id): void {
        $opts = [];
        foreach ($this->cfg['fields'] as $f) { if ($f['type'] === 'select') { $opts[$f['name']] = $this->options($f); } }
        view('resource/form', ['key' => $this->key, 'cfg' => $this->cfg, 'values' => $values, 'errors' => $errors, 'opts' => $opts, 'id' => $id,
                               'title' => ($id ? 'Edit ' : 'New ') . $this->cfg['singular']]);
    }

    public function create(int $id = 0): void { $this->form([], [], null); }

    public function edit(int $id = 0): void {
        $st = db()->prepare("SELECT * FROM {$this->cfg['table']} WHERE {$this->cfg['pk']} = ?");
        $st->execute([$id]);
        $row = $st->fetch();
        if (!$row) { http_response_code(404); exit('Record not found.'); }
        unset($row['password_hash']);
        $this->form($row, [], $id);
    }

    /** @return array{0:array,1:array} [data, errors] */
    private function validate(?int $id): array {
        $data = []; $errors = [];
        foreach ($this->cfg['fields'] as $f) {
            $n = $f['name']; $v = trim((string)($_POST[$n] ?? '')); $label = $f['label'];
            if ($f['type'] === 'image') {
                $file = $_FILES[$n] ?? null;
                if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) { continue; }   // keep existing photo
                if ($file['error'] !== UPLOAD_ERR_OK) { $errors[] = "$label upload failed."; continue; }
                if ($file['size'] > 2 * 1024 * 1024) { $errors[] = "$label must be 2MB or smaller."; continue; }
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
                $map = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                if (!isset($map[$mime]) || !@getimagesize($file['tmp_name'])) { $errors[] = "$label must be a JPG, PNG or WebP image."; continue; }
                $data[$n] = ['tmp' => $file['tmp_name'], 'ext' => $map[$mime]];
                continue;
            }
            if ($v === '') {
                if (!empty($f['required']) || ($f['type'] === 'password' && $id === null)) { $errors[] = "$label is required."; }
                $data[$n] = null; continue;
            }
            switch ($f['type']) {
                case 'text': case 'textarea':
                    if (mb_strlen($v) > ($f['max'] ?? 255)) { $errors[] = "$label is too long."; } break;
                case 'email':
                    if (!filter_var($v, FILTER_VALIDATE_EMAIL)) { $errors[] = "$label must be a valid email."; } break;
                case 'phone':
                    if (!preg_match('/^\+?[0-9]{9,15}$/', $v)) { $errors[] = "$label must be 9-15 digits."; } break;
                case 'number':
                    if (!is_numeric($v) || (float)$v < 0 || (float)$v > 99999999.99) { $errors[] = "$label must be a non-negative number."; } break;
                case 'date':
                    $d = DateTime::createFromFormat('Y-m-d', $v);
                    if (!$d || $d->format('Y-m-d') !== $v) { $errors[] = "$label must be a valid date."; } break;
                case 'enum':
                    if (!in_array($v, $f['enum'], true)) { $errors[] = "$label has an invalid value."; } break;
                case 'select':
                    $o = $f['options'];
                    $st = db()->prepare("SELECT COUNT(*) FROM {$o['table']} WHERE {$o['value']} = ?");
                    $st->execute([$v]);
                    if (!ctype_digit($v) || !$st->fetchColumn()) { $errors[] = "$label is invalid."; } break;
                case 'password':
                    if (strlen($v) < 8) { $errors[] = 'Password must be at least 8 characters.'; } break;
            }
            $data[$n] = $v;
        }
        return [$data, $errors];
    }

    private function save(?int $id): void {
        csrf_check();
        [$data, $errors] = $this->validate($id);
        if (!$errors) {
            $cols = []; $uploads = []; $newFiles = []; $oldFiles = [];
            foreach ($data as $k => $v) {
                if (is_array($v)) { $uploads[$k] = $v; continue; }
                if ($k === 'password') {
                    if ($v !== null) { $cols['password_hash'] = password_hash($v, PASSWORD_DEFAULT); }
                } else { $cols[$k] = $v; }
            }
            try {
                foreach ($uploads as $k => $u) {
                    $name = bin2hex(random_bytes(12)) . '.' . $u['ext'];
                    if (!move_uploaded_file($u['tmp'], $this->uploadDir() . '/' . $name)) { throw new RuntimeException('Could not save the uploaded photo.'); }
                    $newFiles[] = $name; $cols[$k] = $name;
                    if ($id !== null) {
                        $st = db()->prepare("SELECT $k FROM {$this->cfg['table']} WHERE {$this->cfg['pk']} = ?");
                        $st->execute([$id]);
                        if ($o = $st->fetchColumn()) { $oldFiles[] = $o; }
                    }
                }
                if ($id === null) {
                    $names = array_keys($cols);
                    $sql = "INSERT INTO {$this->cfg['table']} (" . implode(',', $names) . ') VALUES (' . implode(',', array_map(fn($c) => ":$c", $names)) . ')';
                    db()->prepare($sql)->execute($cols);
                    flash($this->cfg['singular'] . ' created.');
                } else {
                    $set = implode(',', array_map(fn($c) => "$c = :$c", array_keys($cols)));
                    $cols['_id'] = $id;
                    db()->prepare("UPDATE {$this->cfg['table']} SET $set WHERE {$this->cfg['pk']} = :_id")->execute($cols);
                    flash($this->cfg['singular'] . ' updated.');
                }
                foreach ($oldFiles as $o) { $this->removeFile($o); }
                redirect($this->key . '/index');
            } catch (RuntimeException $ex) {
                foreach ($newFiles as $nf) { $this->removeFile($nf); }
                $errors[] = $ex->getMessage();
            } catch (PDOException $ex) {
                foreach ($newFiles as $nf) { $this->removeFile($nf); }
                if ($ex->getCode() === '23000') { $errors[] = 'Duplicate value (username/email already exists).'; } else { throw $ex; }
            }
        }
        $keep = $data; unset($keep['password']);
        foreach ($keep as $k => $v) { if (is_array($v)) { unset($keep[$k]); } }
        $this->form($keep, $errors, $id);
    }

    public function store(int $id = 0): void { $this->save(null); }
    public function update(int $id = 0): void { $this->save($id ?: null); }

    public function delete(int $id = 0): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect($this->key . '/index'); }
        csrf_check();
        require_admin();
        if ($this->key === 'users' && $id === (int)$_SESSION['user_id']) {
            flash('You cannot delete your own account.', 'err'); redirect('users/index');
        }
        $files = [];
        foreach ($this->cfg['image_cols'] ?? [] as $c) {
            $st = db()->prepare("SELECT $c FROM {$this->cfg['table']} WHERE {$this->cfg['pk']} = ?");
            $st->execute([$id]);
            if ($f = $st->fetchColumn()) { $files[] = $f; }
        }
        try {
            db()->prepare("DELETE FROM {$this->cfg['table']} WHERE {$this->cfg['pk']} = ?")->execute([$id]);
            foreach ($files as $f) { $this->removeFile($f); }
            flash($this->cfg['singular'] . ' deleted.');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') { flash('Cannot delete: record is used by other data (e.g. existing orders).', 'err'); }
            else { throw $ex; }
        }
        redirect($this->key . '/index');
    }
}
