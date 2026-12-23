<?php
/**
 * Module definitions. Every module page (index, add, edit) is driven by one of
 * these arrays, so adding a new module means adding one entry here (SRS 6, Reuse).
 */
function module_config(string $key): array
{
    $departments = [
        '' => 'Select department…', 'Administration' => 'Administration', 'Finance' => 'Finance',
        'IT' => 'IT', 'Library' => 'Library', 'Counseling' => 'Counseling',
        'Maintenance' => 'Maintenance', 'Security' => 'Security', 'Transport' => 'Transport', 'Other' => 'Other',
    ];
    $statuses = ['active' => 'Active', 'on_leave' => 'On leave', 'inactive' => 'Inactive'];
    $statusBadge = fn($r) => '<span class="badge-status s-' . e($r['status']) . '">' . e($statuses[$r['status']] ?? $r['status']) . '</span>';

    $modules = [
        'users' => [
            'table' => 'users', 'dir' => 'users', 'icon' => 'users',
            'title' => 'Admins', 'singular' => 'admin',
            'subtitle' => 'Administrator accounts that can sign in to the system.',
            'public_add' => true,                 // visitors may register (AUTH-1)
            'protect_self' => true,               // nobody deletes the account they are using
            'fields' => [
                'user_name' => ['label' => 'Admin name', 'col' => 6, 'unique' => true, 'hint' => 'Used to sign in.'],
                'email'     => ['label' => 'Email', 'type' => 'email', 'col' => 6],
                'password'  => ['label' => 'Password', 'type' => 'password', 'hint' => 'At least 6 characters. On edit, leave blank to keep the current password.'],
            ],
            'columns' => [
                ['label' => 'Admin name', 'key' => 'user_name', 'strong' => true],
                ['label' => 'Email', 'key' => 'email'],
            ],
            'name' => fn($r) => $r['user_name'],
        ],
        'student' => [
            'table' => 'student_info', 'dir' => 'student', 'icon' => 'student',
            'title' => 'Students', 'singular' => 'student',
            'subtitle' => 'Student records and who added them.',
            'fields' => [
                'first_name' => ['label' => 'First name', 'col' => 6],
                'last_name'  => ['label' => 'Last name', 'col' => 6],
                'email'      => ['label' => 'Email', 'type' => 'email', 'col' => 8],
                'age'        => ['label' => 'Age', 'type' => 'number', 'min' => 1, 'max_value' => 120, 'col' => 4],
            ],
            'columns' => [
                ['label' => 'Name', 'render' => fn($r) => '<strong>' . e($r['first_name'] . ' ' . $r['last_name']) . '</strong>'],
                ['label' => 'Email', 'key' => 'email'],
                ['label' => 'Age', 'key' => 'age'],
                ['label' => 'Added by', 'render' => fn($r, $x) => e($x['users'][$r['user_id']] ?? 'Unknown')],
            ],
            'context' => fn($db) => ['users' => array_column($db->select('users'), 'user_name', 'id')],
            'name' => fn($r) => $r['first_name'] . ' ' . $r['last_name'],
            // STU-3: every new student belongs to the signed-in user
            'before_insert' => function ($data) { $data['user_id'] = $_SESSION['id']; return $data; },
            // STU-6: remember the last added student for 7 days
            'after_insert' => function ($data) { setcookie('laststudent', $data['first_name'], time() + 86400 * 7, '/'); },
        ],
        'teachers' => [
            'table' => 'teachers', 'dir' => 'teachers', 'icon' => 'teacher',
            'title' => 'Teachers', 'singular' => 'teacher',
            'subtitle' => 'Teaching staff records.',
            'fields' => [
                'first_name'  => ['label' => 'First name', 'col' => 6],
                'second_name' => ['label' => 'Second name', 'col' => 6],
                'email'       => ['label' => 'Email', 'type' => 'email'],
            ],
            'columns' => [
                ['label' => 'Name', 'render' => fn($r) => '<strong>' . e($r['first_name'] . ' ' . $r['second_name']) . '</strong>'],
                ['label' => 'Email', 'key' => 'email'],
            ],
            'name' => fn($r) => $r['first_name'] . ' ' . $r['second_name'],
        ],
        'classroom' => [
            'table' => 'classroom', 'dir' => 'classroom', 'icon' => 'classroom',
            'title' => 'Classrooms', 'singular' => 'classroom',
            'subtitle' => 'Rooms, their capacity and subject.',
            'fields' => [
                'class_name' => ['label' => 'Class name', 'col' => 6],
                'capacity'   => ['label' => 'Capacity', 'type' => 'number', 'min' => 1, 'max_value' => 500, 'col' => 6, 'hint' => 'Number of seats.'],
                'subject'    => ['label' => 'Subject'],
            ],
            'columns' => [
                ['label' => 'Class', 'key' => 'class_name', 'strong' => true],
                ['label' => 'Capacity', 'key' => 'capacity'],
                ['label' => 'Subject', 'key' => 'subject'],
            ],
            'name' => fn($r) => $r['class_name'],
        ],
        'staff' => [
            'table' => 'staff', 'dir' => 'staff', 'icon' => 'staff',
            'title' => 'Staff', 'singular' => 'staff member',
            'subtitle' => 'Administrative and support employees.',
            'fields' => [
                'first_name' => ['label' => 'First name', 'col' => 6, 'max' => 100],
                'last_name'  => ['label' => 'Last name', 'col' => 6, 'max' => 100],
                'email'      => ['label' => 'Email', 'type' => 'email', 'col' => 6, 'unique' => true],
                'phone'      => ['label' => 'Phone', 'col' => 6, 'required' => false, 'max' => 30, 'placeholder' => '+20 100 000 0000'],
                'position'   => ['label' => 'Position', 'col' => 6, 'max' => 120, 'placeholder' => 'e.g. Accountant'],
                'department' => ['label' => 'Department', 'type' => 'select', 'options' => $departments, 'col' => 6],
                'hire_date'  => ['label' => 'Hire date', 'type' => 'date', 'col' => 6],
                'status'     => ['label' => 'Status', 'type' => 'select', 'options' => $statuses, 'col' => 6],
            ],
            'columns' => [
                ['label' => 'Name', 'render' => fn($r) => '<strong>' . e($r['first_name'] . ' ' . $r['last_name']) . '</strong><div class="sub">' . e($r['email']) . '</div>'],
                ['label' => 'Position', 'render' => fn($r) => e($r['position']) . '<div class="sub">' . e($r['department']) . '</div>'],
                ['label' => 'Phone', 'render' => fn($r) => $r['phone'] !== '' ? e($r['phone']) : '<span class="muted">—</span>'],
                ['label' => 'Hired', 'render' => fn($r) => e(date('d M Y', strtotime($r['hire_date'])))],
                ['label' => 'Status', 'render' => $statusBadge],
            ],
            'stats' => function ($rows) {
                $n = fn($s) => count(array_filter($rows, fn($r) => $r['status'] === $s));
                return [['Total staff', count($rows)], ['Active', $n('active')], ['On leave', $n('on_leave')], ['Inactive', $n('inactive')]];
            },
            'name' => fn($r) => $r['first_name'] . ' ' . $r['last_name'],
        ],
    ];
    $cfg = $modules[$key];
    $cfg['key'] = $key;
    $cfg['defaults'] = ['status' => 'active'];
    return $cfg;
}
