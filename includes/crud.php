<?php
/** Generic list / add / edit / delete pages driven by module_config(). */
require_once __DIR__ . '/modules.php';

/** Validation rules for a module, built from its field list. */
function module_rules(array $cfg, bool $editing): array
{
    $rules = [];
    foreach ($cfg['fields'] as $name => $f) {
        if (($f['type'] ?? '') === 'password' && $editing) {
            $f['required'] = false;      // blank = keep current password
        }
        $rules[$name] = $f;
    }
    return $rules;
}

/** Turn validated data into database values (hash passwords, drop blank ones). */
function module_prepare(array $cfg, array $clean): array
{
    foreach ($cfg['fields'] as $name => $f) {
        if (($f['type'] ?? '') === 'password') {
            if (($clean[$name] ?? '') === '') {
                unset($clean[$name]);
            } else {
                $clean[$name] = password_hash($clean[$name], PASSWORD_DEFAULT);
            }
        }
    }
    return $clean;
}

function crud_index(array $cfg): void
{
    require_login();
    csrf_verify();
    $db = db();
    $list = url($cfg['dir'] . '/index.php');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = (int) $_POST['id'];
        if (!empty($cfg['protect_self']) && $id === (int) $_SESSION['id']) {
            flash('warning', 'You cannot delete the account you are signed in with.');
        } elseif ($db->delete($cfg['table'], $id)) {
            flash('danger', ucfirst($cfg['singular']) . ' deleted.');
        } else {
            flash('danger', 'The ' . $cfg['singular'] . ' could not be deleted.');   // SAFE-3
        }
        header('Location: ' . $list);
        exit;
    }

    $rows = $db->select($cfg['table']);
    $ctx = isset($cfg['context']) ? $cfg['context']($db) : [];
    $pageTitle = $cfg['title'];
    $active = $cfg['key'];
    include __DIR__ . '/../header.php';

    echo page_head($cfg['title'], $cfg['subtitle'], url($cfg['dir'] . '/add.php'), 'Add ' . $cfg['singular']);
    echo flash_render();

    if (isset($cfg['stats'])) {
        echo '<div class="stat-strip">';
        foreach ($cfg['stats']($rows) as [$label, $n]) {
            echo '<div class="stat-mini"><span>' . e($label) . '</span><strong>' . (int) $n . '</strong></div>';
        }
        echo '</div>';
    }
    ?>
    <div class="panel">
      <div class="panel-tools">
        <div class="search-box"><?= icon('search', 16) ?>
          <input type="search" class="form-control" placeholder="Search <?= e(strtolower($cfg['title'])) ?>…" data-filter="#list-table" aria-label="Search">
        </div>
        <span class="muted"><span id="row-count"><?= count($rows) ?></span> <?= count($rows) === 1 ? 'record' : 'records' ?></span>
      </div>
      <div class="table-responsive">
        <table class="table data-table" id="list-table">
          <thead><tr><th style="width:3rem">#</th>
            <?php foreach ($cfg['columns'] as $c): ?><th><?= e($c['label']) ?></th><?php endforeach; ?>
            <th class="text-end">Actions</th></tr></thead>
          <tbody>
          <?php foreach ($rows as $i => $r): ?>
            <tr>
              <td class="muted"><?= $i + 1 ?></td>
              <?php foreach ($cfg['columns'] as $c): ?>
                <td><?= isset($c['render']) ? $c['render']($r, $ctx) : (!empty($c['strong']) ? '<strong>' . e($r[$c['key']]) . '</strong>' : e($r[$c['key']])) ?></td>
              <?php endforeach; ?>
              <td class="text-end actions">
                <a class="btn btn-sm btn-soft" href="<?= e(url($cfg['dir'] . '/edit.php?id=' . $r['id'])) ?>"><?= icon('edit', 15) ?> Edit</a>
                <button type="button" class="btn btn-sm btn-soft-danger" data-bs-toggle="modal" data-bs-target="#confirmDelete"
                        data-id="<?= (int) $r['id'] ?>" data-name="<?= e($cfg['name']($r)) ?>"><?= icon('trash', 15) ?> Delete</button>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="empty-state" id="empty-state" <?= $rows ? 'hidden' : '' ?>>
        <?= icon($cfg['icon'], 32) ?>
        <p><?= $rows ? 'No records match your search.' : 'No ' . e(strtolower($cfg['title'])) . ' yet.' ?></p>
        <?php if (!$rows): ?><a class="btn btn-primary btn-sm" href="<?= e(url($cfg['dir'] . '/add.php')) ?>"><?= icon('plus', 15) ?> Add the first one</a><?php endif; ?>
      </div>
    </div>
    <?php
    $hasDelete = true;
    include __DIR__ . '/../footer.php';
}

function crud_form(array $cfg, ?int $id = null): void
{
    $editing = $id !== null;
    $guestRegister = !$editing && !empty($cfg['public_add']) && !is_logged_in();
    if (!$guestRegister) {
        require_login();
    }
    csrf_verify();
    $db = db();
    $list = $cfg['dir'] . '/index.php';

    $record = [];
    if ($editing) {
        $record = $db->selectone($cfg['table'], $id);
        if (!$record) {
            flash('warning', ucfirst($cfg['singular']) . ' not found.');
            redirect($list);
        }
    }

    $values = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : ($editing ? $record : $cfg['defaults']);
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$clean, $errors] = validate($_POST, module_rules($cfg, $editing), ['table' => $cfg['table'], 'id' => $id]);
        if (!$errors) {
            $data = module_prepare($cfg, $clean);
            if ($editing) {
                $ok = $db->update($data, $cfg['table'], $id);
            } else {
                if (isset($cfg['before_insert'])) {
                    $data = $cfg['before_insert']($data);
                }
                $ok = $db->insert($data, $cfg['table']);
            }
            if ($ok) {
                if (!$editing && isset($cfg['after_insert'])) {
                    $cfg['after_insert']($clean);
                }
                if ($guestRegister) {
                    flash('success', 'Account created. You can sign in now.');
                    redirect('users/login.php');
                }
                flash('success', ucfirst($cfg['singular']) . ($editing ? ' updated.' : ' added.'));
                redirect($list);
            }
            flash('danger', 'The ' . $cfg['singular'] . ' could not be saved. Please try again.');   // SAFE-3
        }
    }

    $pageTitle = ($editing ? 'Edit ' : ($guestRegister ? 'Create account' : 'Add ')) . ($guestRegister ? '' : $cfg['singular']);
    $active = $cfg['key'];
    include __DIR__ . '/../header.php';

    ?>
    <?php if ($guestRegister): ?>
      <div class="auth-wrap"><div class="auth-card">
        <div class="auth-logo"><?= icon('school', 28) ?></div>
        <h1>Create your account</h1><p class="muted">Register to start managing the school.</p>
    <?php else: ?>
      <?= page_head(($editing ? 'Edit ' : 'Add ') . $cfg['singular'], $editing ? 'Update the details below.' : 'Fill in the details below.') ?>
      <div class="form-card">
    <?php endif; ?>
        <?= flash_render() ?>
        <form method="post" novalidate>
          <?= csrf_field() ?>
          <div class="row g-3">
            <?php foreach ($cfg['fields'] as $name => $f) { echo form_field($name, $f, $values, $errors); } ?>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $guestRegister ? 'Create account' : ($editing ? 'Save changes' : 'Save ' . e($cfg['singular'])) ?></button>
            <a class="btn btn-light" href="<?= e(url($guestRegister ? 'users/login.php' : $list)) ?>"><?= $guestRegister ? 'I already have an account' : 'Cancel' ?></a>
          </div>
        </form>
    <?php if ($guestRegister): ?></div></div><?php else: ?></div><?php endif; ?>
    <?php
    include __DIR__ . '/../footer.php';
}

/** JSON endpoint for a module (SRS 4.7). Needs a signed-in session (API-5). */
function crud_api(array $cfg): void
{
    header('Content-Type: application/json; charset=utf-8');
    $send = function (int $code, string $message, array $extra = []) {
        http_response_code($code);
        echo json_encode(array_merge(['message' => $message], $extra));
        exit;
    };
    if (!is_logged_in()) {
        $send(401, 'Authentication required. Sign in first.');
    }
    $db = db();
    $method = $_SERVER['REQUEST_METHOD'];
    $body = json_decode(file_get_contents('php://input'), true);
    $body = is_array($body) ? $body : [];

    if ($method === 'GET') {
        $rows = $db->select($cfg['table']);
        foreach ($rows as &$r) {
            unset($r['password']);            // never expose hashes
        }
        $rows ? print json_encode($rows) : $send(404, 'No records found.');
    } elseif ($method === 'POST') {
        [$clean, $errors] = validate($_POST ?: $body, module_rules($cfg, false), ['table' => $cfg['table']]);
        if ($errors) {
            $send(422, 'Validation failed.', ['errors' => $errors]);
        }
        $data = module_prepare($cfg, $clean);
        if (isset($cfg['before_insert'])) {
            $data = $cfg['before_insert']($data);
        }
        $db->insert($data, $cfg['table']) ? $send(201, ucfirst($cfg['singular']) . ' added successfully.') : $send(500, 'Could not save the record.');
    } elseif ($method === 'DELETE') {
        $id = (int) ($body['id'] ?? $_GET['id'] ?? 0);
        if (!empty($cfg['protect_self']) && $id === (int) $_SESSION['id']) {
            $send(403, 'You cannot delete your own account.');
        }
        $db->delete($cfg['table'], $id) ? $send(200, ucfirst($cfg['singular']) . ' deleted successfully.') : $send(404, 'Record not found or could not be deleted.');
    } else {
        $send(405, 'Method not allowed.');
    }
}
