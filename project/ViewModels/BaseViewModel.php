<?php
// ViewModel dasar: helper untuk data binding template HTML
abstract class BaseViewModel
{
    // Sanitasi output
    protected function e($v)
    {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }

    // Baca template .html lalu ganti placeholder {{...}} dengan data
    protected function view($file, $vars = [])
    {
        $html = file_get_contents(__DIR__ . '/../Views/' . $file . '.html');
        $map = [];
        foreach ($vars as $key => $value) {
            $map['{{' . $key . '}}'] = $value;
        }
        return strtr($html, $map);
    }

    // Bangun <option> untuk dropdown. $items = [value => label]
    protected function options($items, $selected = null)
    {
        $out = '';
        foreach ($items as $value => $label) {
            $sel = ((string)$value === (string)$selected) ? ' selected' : '';
            $out .= '<option value="' . $this->e($value) . '"' . $sel . '>' . $this->e($label) . '</option>';
        }
        return $out;
    }

    // Halaman daftar (template list.html dipakai semua entity)
    protected function listPage($title, $entity, $thead, $rows)
    {
        if ($rows === '') {
            $rows = '<tr><td colspan="9" class="kosong">Belum ada data</td></tr>';
        }
        return $this->view('list', [
            'title'  => $title,
            'entity' => $entity,
            'thead'  => $thead,
            'rows'   => $rows,
        ]);
    }
}
