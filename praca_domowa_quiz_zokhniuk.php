<?php
session_start();



$pytania = [
[
'tresc' => '1. Jakim znakiem rozpoczynają się wszystkie zmienne w PHP?',
'opcje' => ['$','@','#','&'],
'poprawna'=> 0
],
[
'tresc' => '2. Która funkcja służy do uruchomienia lub wznowienia sesji?',
'opcje' => ['start_session()','session_begin()','session_start()','init_session()'],
'poprawna' => 2
],
[
'tresc' => '3. Jak w PHP połączyć dwa ciągi znaków (konkatenacja)?',
'opcje' => ['Za pomocą znaku +', 'Za pomocą kropki .', 'Za pomocą przecinka ,', 'Za pomocą znaku &'],
'poprawna' => 1
],
[
'tresc' => '4. Która tablica superglobalna przechowuje dane z formularza wysłanego metodą POST?',
'opcje' => ['$_GET', '$_SESSION', '$_REQUEST_POST', '$_POST'],
'poprawna' => 3
],
[
'tresc' => '5. Jak zakończyć działanie skryptu PHP w dowolnym miejscu?',
'opcje' => ['stop()', 'exit()', 'end()', 'break()'],
'poprawna' => 1
],
];


if(isset($_POST['reset'])) {
    session_unset();
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if(!isset($_SESSION['nr_pytania'])) {
    $_SESSION['nr_pytania'] = 0;
    $_SESSION['wynik'] = 0;
}

if (isset($_POST['odpowiedz'])) {
    $aktualny_indeks = $_SESSION['nr_pytania'];
    if(isset($pytania[$aktualny_indeks])) {
        $wybranaOpcja = (int)$_POST["odpowiedz"];
        if($wybranaOpcja === $pytania[$aktualny_indeks]['poprawna']) {
            $_SESSION['wynik']++;
        }
        $_SESSION['nr_pytania']++;
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$aktualny_indeks = $_SESSION['nr_pytania'];
$Liczba_pytan = count($pytania);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Quiz</h1>
    <?php if($aktualny_indeks < $Liczba_pytan): ?>
        <p><?php echo $pytania[$aktualny_indeks]['tresc']; ?></p>
        <form method="post">
            <?php foreach($pytania[$aktualny_indeks]['opcje'] as $indeks => $opcja): ?>
                <label>
                    <input type="radio" name="odpowiedz" value="<?php echo $indeks; ?>">
                    <?php echo $opcja; ?>
                </label><br>
            <?php endforeach; ?>
            <button type="submit">Odpowiedz</button>
        </form>
    <?php else: ?>
        <h2>Quiz zakończony!</h2>
        <p>Twój wynik: <?php echo $_SESSION['wynik']; ?>/<?php echo $Liczba_pytan; ?></p>
        <form method="post">
            <button type="submit" name="reset">Rozpocznij ponownie</button>
        </form>
    <?php endif; ?>
</body>
</html>