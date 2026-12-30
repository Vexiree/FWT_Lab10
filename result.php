<?php
mb_internal_encoding('UTF-8');

function make_char_map($chars)
{
    $map = [];
    $len = mb_strlen($chars, 'UTF-8');
    for ($i = 0; $i < $len; $i++) {
        $ch = mb_substr($chars, $i, 1, 'UTF-8');
        $map[$ch] = true;
    }
    return $map;
}

function format_symbol($ch)
{
    if ($ch === ' ') {
        return 'Пробел';
    }
    if ($ch === "\n") {
        return 'Перенос строки';
    }
    if ($ch === "\t") {
        return 'Табуляция';
    }
    return $ch;
}

function test_symbs($text)
{
    $symbs = [];
    $l_text = mb_strtolower($text, 'UTF-8');
    $len = mb_strlen($l_text, 'UTF-8');

    for ($i = 0; $i < $len; $i++) {
        $ch = mb_substr($l_text, $i, 1, 'UTF-8');
        if (isset($symbs[$ch])) {
            $symbs[$ch]++;
        } else {
            $symbs[$ch] = 1;
        }
    }

    ksort($symbs, SORT_STRING);
    return $symbs;
}

function test_it($text)
{
    $digits = make_char_map('0123456789');
    $lower_letters = make_char_map('abcdefghijklmnopqrstuvwxyzабвгдеёжзийклмнопрстуфхцчшщъыьэюя');
    $upper_letters = make_char_map('ABCDEFGHIJKLMNOPQRSTUVWXYZАБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ');
    $punct = make_char_map('.,!?;:-–—"\'«»„“”()[]{}…');
    $spaces = make_char_map(" \n\t");

    $len = mb_strlen($text, 'UTF-8');
    $digit_amount = 0;
    $lower_amount = 0;
    $upper_amount = 0;
    $punct_amount = 0;
    $word_amount = 0;
    $word = '';
    $words = [];

    for ($i = 0; $i < $len; $i++) {
        $ch = mb_substr($text, $i, 1, 'UTF-8');
        $is_separator = false;

        if (array_key_exists($ch, $digits)) {
            $digit_amount++;
        } elseif (array_key_exists($ch, $lower_letters)) {
            $lower_amount++;
        } elseif (array_key_exists($ch, $upper_letters)) {
            $upper_amount++;
        } elseif (array_key_exists($ch, $punct)) {
            $punct_amount++;
            $is_separator = true;
        } elseif (array_key_exists($ch, $spaces)) {
            $is_separator = true;
        }

        if ($is_separator) {
            if ($word !== '') {
                $key = mb_strtolower($word, 'UTF-8');
                if (isset($words[$key])) {
                    $words[$key]++;
                } else {
                    $words[$key] = 1;
                }
                $word_amount++;
                $word = '';
            }
        } else {
            $word .= $ch;
        }
    }

    if ($word !== '') {
        $key = mb_strtolower($word, 'UTF-8');
        if (isset($words[$key])) {
            $words[$key]++;
        } else {
            $words[$key] = 1;
        }
        $word_amount++;
    }

    $letters_amount = $lower_amount + $upper_amount;
    ksort($words, SORT_STRING);
    $symbs = test_symbs($text);

    echo '<h3>Общая статистика</h3>';
    echo '<table class="result-table">';
    echo '<thead><tr><th>Показатель</th><th class="num-col">Значение</th></tr></thead>';
    echo '<tbody>';
    echo '<tr><td>Количество символов</td><td class="num-col">' . $len . '</td></tr>';
    echo '<tr><td>Количество букв</td><td class="num-col">' . $letters_amount . '</td></tr>';
    echo '<tr><td>Количество строчных букв</td><td class="num-col">' . $lower_amount . '</td></tr>';
    echo '<tr><td>Количество заглавных букв</td><td class="num-col">' . $upper_amount . '</td></tr>';
    echo '<tr><td>Количество знаков препинания</td><td class="num-col">' . $punct_amount . '</td></tr>';
    echo '<tr><td>Количество цифр</td><td class="num-col">' . $digit_amount . '</td></tr>';
    echo '<tr><td>Количество слов (всего / уникальных)</td><td class="num-col">' . $word_amount . ' / ' . count($words) . '</td></tr>';
    echo '</tbody></table>';

    echo '<div class="tables-grid">';

    echo '<div>';
    echo '<h3>Вхождения символов</h3>';
    echo '<table class="result-table">';
    echo '<thead><tr><th>Символ</th><th class="num-col">Количество</th></tr></thead>';
    echo '<tbody>';
    foreach ($symbs as $symbol => $count) {
        $display = htmlspecialchars(format_symbol($symbol), ENT_QUOTES, 'UTF-8');
        echo '<tr><td>' . $display . '</td><td class="num-col">' . $count . '</td></tr>';
    }
    echo '</tbody></table>';
    echo '</div>';

    echo '<div>';
    echo '<h3>Список слов</h3>';
    if (count($words) > 0) {
        echo '<table class="result-table">';
        echo '<thead><tr><th>Слово</th><th class="num-col">Количество</th></tr></thead>';
        echo '<tbody>';
        foreach ($words as $w => $count) {
            echo '<tr><td>' . htmlspecialchars($w, ENT_QUOTES, 'UTF-8') . '</td><td class="num-col">' . $count . '</td></tr>';
        }
        echo '</tbody></table>';
    } else {
        echo '<p>Слова в тексте не найдены.</p>';
    }
    echo '</div>';

    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Лабораторная работа №10</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Clarity+City:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
  <header class="header">
    <div class="logo-area">
      <h1>ThreeSalads</h1>
    </div>
  </header>

  <main class="main-content">
    <div class="card">
      <h2>Результаты анализа текста</h2>
      <?php
      if (isset($_POST['data']) && $_POST['data'] !== '') {
          $normalized_text = str_replace(["\r\n", "\r"], "\n", $_POST['data']);
          echo '<h3>Исходный текст</h3>';
          echo '<div class="src_text">' . nl2br(htmlspecialchars($normalized_text, ENT_QUOTES, 'UTF-8')) . '</div>';
          test_it($normalized_text);
      } else {
          echo '<div class="src_error">Нет текста для анализа</div>';
      }
      ?>
      <div class="form-actions">
        <a class="btn" href="index.html">Другой анализ</a>
      </div>
    </div>
  </main>

  <footer class="footer">
    <p>Email: example@gmail.com | Phone: +7(999)999-99-99</p>
    <p>2026. My Website. All rights reserved</p>
  </footer>
</body>

</html>
