<?php
/** Small view helpers: icons, page headings, form fields. */

function icon(string $name, int $size = 18): string
{
    static $paths = [
        'home'      => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'users'     => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'user'      => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'student'   => '<path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/>',
        'teacher'   => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        'classroom' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/>',
        'staff'     => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'login'     => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>',
        'plus'      => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'edit'      => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/>',
        'trash'     => '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>',
        'search'    => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'menu'      => '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
        'arrow'     => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
        'back'      => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
        'school'    => '<path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6"/><path d="M12 9v2"/>',
    ];
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
        . 'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

/** Page title row with an optional primary action button. */
function page_head(string $title, string $subtitle = '', string $actionHref = '', string $actionLabel = '', string $actionIcon = 'plus'): string
{
    $html = '<div class="page-head"><div><h1>' . e($title) . '</h1>';
    if ($subtitle !== '') {
        $html .= '<p>' . e($subtitle) . '</p>';
    }
    $html .= '</div>';
    if ($actionHref !== '') {
        $html .= '<a class="btn btn-primary" href="' . e($actionHref) . '">' . icon($actionIcon, 16) . ' ' . e($actionLabel) . '</a>';
    }
    return $html . '</div>';
}

/** One labelled form control with its hint and validation message. */
function form_field(string $name, array $f, array $values, array $errors): string
{
    $type = $f['type'] ?? 'text';
    $label = $f['label'] ?? ucfirst(str_replace('_', ' ', $name));
    $value = $type === 'password' ? '' : ($values[$name] ?? '');
    $bad = isset($errors[$name]);
    $cls = 'form-control' . ($bad ? ' is-invalid' : '');
    $id = 'f_' . $name;
    $req = ($f['required'] ?? true) ? ' <span class="req">*</span>' : '';

    $html = '<div class="col-md-' . (int) ($f['col'] ?? 12) . '"><label class="form-label" for="' . $id . '">' . e($label) . $req . '</label>';
    if ($type === 'select') {
        $html .= '<select class="form-select' . ($bad ? ' is-invalid' : '') . '" id="' . $id . '" name="' . e($name) . '">';
        foreach ($f['options'] as $k => $text) {
            $html .= '<option value="' . e($k) . '"' . ((string) $value === (string) $k ? ' selected' : '') . '>' . e($text) . '</option>';
        }
        $html .= '</select>';
    } else {
        $attrs = $type === 'number' ? ' inputmode="numeric" min="' . (int) ($f['min'] ?? 0) . '" max="' . (int) ($f['max_value'] ?? 100000) . '"' : '';
        $html .= '<input class="' . $cls . '" id="' . $id . '" type="' . ($type === 'text' ? 'text' : e($type)) . '" name="' . e($name) . '" value="' . e($value) . '"'
            . $attrs . (isset($f['placeholder']) ? ' placeholder="' . e($f['placeholder']) . '"' : '')
            . ($type === 'password' ? ' autocomplete="new-password"' : '') . '>';
    }
    if ($bad) {
        $html .= '<div class="invalid-feedback">' . e($errors[$name]) . '</div>';
    } elseif (!empty($f['hint'])) {
        $html .= '<div class="form-text">' . e($f['hint']) . '</div>';
    }
    return $html . '</div>';
}
