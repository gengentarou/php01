<?php

require_once('config/status_codes.php');
// echo('<pre>');
// var_dump($status_codes);
// echo('</pre>');

$random_numbers = array_rand($status_codes, 4);
echo('<pre>');
var_dump($random_numbers);
echo('</pre>');

foreach ($random_numbers as $index) {
    $options[] = $status_codes[$index];
}
// echo ('<pre>');
// var_dump($options);
// echo ('</pre>');

$question = $options[mt_rand(0, 3)];
// echo ('<pre>');
// var_dump($question);
// echo ('</pre>');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>status codes Quiz</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="/php03">
                Status Code Quiz
            </a>
        </div>
    </header>

    <main>
        <div class="quiz__content">
            <div class="question">
                <p class="question__text">Q. 以下の内容に当てはまるステータスコードを選んでください</p>
                <p class="question__text"></p>
            </div>
            <form class="quiz-form" action="result.php" method="post">
                <input type="hidden" name="answer_code" value="">
                <div class="quiz-form__item">
                    <div class="quiz-form__group">
                        <input class="quiz-form__radio" id="" type="radio" name="option" value="">
                        <label class="quiz-form__label" for="">
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="quiz-form__button">
                    <button class="quiz-form__button-submit" type="submit">
                        回答
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>

