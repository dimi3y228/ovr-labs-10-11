<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>№11 · Таблица умножения</title>
<style>
body { margin:3%; font:16px Arial; color:#172d47; background:#eff3fa }
header,main,nav,.cards { display:flex; gap:10px }
header,.cards { flex-wrap:wrap }
main { margin:20px 0; overflow:auto; align-items:start }
nav { flex-direction:column; text-align:center }
a { color:#1748c6; text-decoration:none }
a:hover { text-decoration:underline }
header a,nav a,.card { padding:10px; background:white; border-radius:8px }
.active { background:#1748c6; color:white }
table { width:100%; border-collapse:collapse; background:white }
td { border:1px solid #71849c; text-align:center; padding:14px 6px; white-space:nowrap }
.cards { flex:1 }
.card { flex:1 1 190px; text-align:center; line-height:2 }
.card:only-child,td:only-child { font-size:25px }
</style>
<h1>Таблица умножения</h1>
<?php
date_default_timezone_set('Europe/Moscow');
$type = $_GET['html_type'] ?? '';
if (!in_array($type, ['TABLE','DIV'], true)) $type = '';
$n = filter_input(INPUT_GET, 'content', FILTER_VALIDATE_INT);
if ($n < 2 || $n > 9) $n = 0;
$columns = $n ? [$n] : range(2,9);

// Меню сохраняет второй параметр, а числа открывают только столбец.
function menu($label, $type, $n, $active) {
    $class = $active ? 'active' : '';
    $url = http_build_query(array_filter(['html_type'=>$type, 'content'=>$n]), '', '&amp;');
    echo "<a class='$class' href='?$url'>$label</a>";
}
function num($x) {
    return $x <= 9 ? "<a href='?content=$x'>$x</a>" : $x;
}
function example($a, $b) {
    return num($a).' × '.num($b).' = '.num($a*$b);
}
echo '<header>';
menu('Табличная верстка', 'TABLE', $n, $type === 'TABLE');
menu('Блочная верстка', 'DIV', $n, $type === 'DIV');
echo '</header><main><nav>';
menu('Всё', $type, 0, !$n);
for ($i=2; $i<=9; $i++) menu($i, $type, $i, $n === $i);
echo '</nav>';

if ($type === 'DIV') {
    // Один блок на каждый множитель.
    echo '<div class="cards">';
    foreach ($columns as $a) {
        echo "<div class='card'><b>На $a</b><br>";
        for ($b=2; $b<=9; $b++) echo example($a,$b).'<br>';
        echo '</div>';
    }
    echo '</div>';
} else {
    // Одна ячейка на каждый пример.
    echo '<table>';
    for ($b=2; $b<=9; $b++) {
        echo '<tr>';
        foreach ($columns as $a) echo '<td>'.example($a,$b).'</td>';
        echo '</tr>';
    }
    echo '</table>';
}
?>
</main>
<footer>
    <?= $type === 'DIV' ? 'Блочная верстка' : 'Табличная верстка' ?> ·
    <?= $n ? "Столбец на $n" : 'Вся таблица' ?> · <?= date('d.m.Y H:i:s') ?>
</footer>
</html>
