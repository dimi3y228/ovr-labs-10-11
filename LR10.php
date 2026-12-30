<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>№10 · Анализ текста</title>
<style>
body { max-width:700px; margin:30px auto; padding:0 15px; font:17px Arial; color:#183448 }
textarea,table { width:100%; margin:12px 0; border-collapse:collapse; font:inherit }
td { border:1px solid #99aabb; padding:7px; overflow-wrap:anywhere }
p { color:teal; font-style:italic; white-space:pre-wrap; overflow-wrap:anywhere }
button,a { background:teal; color:white; padding:10px; border:0; font:inherit; display:inline-block }
</style>
<h1>Анализ текста</h1>
<?php if ($_SERVER['REQUEST_METHOD'] === 'GET'): ?>
<form method="post">
    <label>Введите текст<textarea name="data" rows="7"></textarea></label>
    <button>Анализировать</button>
</form>
<?php else:
// Одна функция для всех трёх таблиц.
function showTable($title, $rows) {
    echo "<table><caption>$title</caption>";
    foreach ($rows as $key => $count) {
        $key = [" "=>"Пробел", "\n"=>"Перенос строки", "\t"=>"Табуляция"][$key] ?? $key;
        echo '<tr><td>'.htmlspecialchars($key)."</td><td>$count</td></tr>";
    }
    if (!$rows) echo '<tr><td>Нет слов</td></tr>';
    echo '</table>';
}

$text = $_POST['data'] ?? '';
if (!is_string($text) || $text === '') {
    echo '<p>Нет текста для анализа</p>';
} elseif (!mb_check_encoding($text, 'UTF-8')) {
    echo '<p>Нужен текст в UTF-8</p>';
} else {
    $text = str_replace("\r\n", "\n", $text);
    echo '<p>'.htmlspecialchars($text).'</p>';
    // Повторы считаем без учёта регистра.
    $lower = mb_strtolower($text, 'UTF-8');
    preg_match_all('/\p{L}+/u', $lower, $matches);
    $words = array_count_values($matches[0]);
    uksort($words, fn($a,$b) => str_replace('ё','её',$a) <=> str_replace('ё','её',$b));

    // Заглавные и строчные буквы считаем в исходном тексте.
    $stats = ['Символы с пробелами' => mb_strlen($text, 'UTF-8'), 'Слова' => count($matches[0])];
    $groups = ['Буквы'=>'L', 'Строчные'=>'Ll', 'Заглавные'=>'Lu', 'Знаки препинания'=>'P', 'Цифры'=>'Nd'];
    foreach ($groups as $name => $code) {
        $stats[$name] = preg_match_all('/\p{'.$code.'}/u', $text);
    }
    showTable('Сводка', $stats);
    showTable('Частота слов', $words);
    showTable('Частота символов', array_count_values(mb_str_split($lower, 1, 'UTF-8')));
}
?>
<a href="?">Другой анализ</a>
<?php endif; ?>
</html>
