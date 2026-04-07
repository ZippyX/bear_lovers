<?php
echo "<pre>🔍 GET-данные:\n";
print_r($_GET);
echo "\n📦 ptype массив: ";
print_r($_GET['ptype'] ?? 'ПУСТО');
echo "</pre>";
// exit; // раскомментируйте, чтобы остановить выполнение здесь
?>

<?php
// ================= НАСТРОЙКИ ПОДКЛЮЧЕНИЯ К БД =================
$db_config = [
    'host'     => 'localhost',
    'dbname'   => 'vote_database',
    'username' => 'root',        // 👈 Ваш логин
    'password' => '',            // 👈 Ваш пароль
    'charset'  => 'utf8mb4',
];

$dsn = "mysql:host={$db_config['host']};dbname={$db_config['dbname']};charset={$db_config['charset']}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Создание таблиц (аналог CreateTables)
function CreateTables(PDO $db): void {
    $db->exec("CREATE TABLE IF NOT EXISTS Votes (
        ID INT AUTO_INCREMENT PRIMARY KEY
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
    $db->exec("CREATE TABLE IF NOT EXISTS Items (
        ID INT AUTO_INCREMENT PRIMARY KEY,
        Title VARCHAR(255) NOT NULL,
        Votes_ID INT NOT NULL,
        FOREIGN KEY (Votes_ID) REFERENCES Votes(ID) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}

// Генерация графика в base64 (аналог MakePlot_b64)
function MakePlot_b64(array $data_x, array $data_y): string {
    $width = 600;
    $height = 400;
    $pad = 50;

    $im = imagecreatetruecolor($width, $height);
    $bg    = imagecolorallocate($im, 255, 255, 255);
    $bar   = imagecolorallocate($im, 70, 130, 180);
    $txt   = imagecolorallocate($im, 0, 0, 0);
    imagefill($im, 0, 0, $bg);

    if (empty($data_x)) {
        $text = iconv('UTF-8', 'WINDOWS-1251//IGNORE', 'no data');
        imagestring($im, 4, $width/2 - 60, $height/2 - 10, $text, $txt);
        ob_start(); imagepng($im); imagedestroy($im);
        return "data:image/png;base64," . base64_encode(ob_get_clean());
    }

    $maxVal = max($data_y) ?: 1;
    $n      = count($data_x);
    $barW   = ($width - 2 * $pad) / $n;

    for ($i = 0; $i < $n; $i++) {
        $h  = ($data_y[$i] / $maxVal) * ($height - 2 * $pad - 20);
        $x1 = $pad + $i * $barW + 5;
        $y1 = $height - $pad - $h;
        $x2 = $x1 + $barW - 10;
        $y2 = $height - $pad;

        imagefilledrectangle($im, $x1, $y1, $x2, $y2, $bar);
        imagerectangle($im, $x1, $y1, $x2, $y2, $txt);

        $label = iconv('UTF-8', 'WINDOWS-1251//IGNORE', $data_x[$i]);
        imagestring($im, 2, $x1, $y2 + 5, $label, $txt);
        imagestring($im, 2, $x1 + ($x2 - $x1)/2 - 4, $y1 - 15, (string)$data_y[$i], $txt);
    }

    $title = iconv('UTF-8', 'WINDOWS-1251//IGNORE', 'Linux in action');
    $yLabel = iconv('UTF-8', 'WINDOWS-1251//IGNORE', 'Y-disto population');
    $xLabel = iconv('UTF-8', 'WINDOWS-1251//IGNORE', 'X-disto name');
    
    imagestring($im, 4, $width/2 - 60, 10, $title, $txt);
    imagestring($im, 3, 5, $height/2, $yLabel, $txt);
    imagestring($im, 3, $width/2 - 40, $height - 15, $xLabel, $txt);

    ob_start();
    imagepng($im);
    imagedestroy($im);
    $imgData = ob_get_clean();

    return "data:image/png;base64," . base64_encode($imgData);
}

// ================= ИНИЦИАЛИЗАЦИЯ =================
try {
    $db = new PDO($dsn, $db_config['username'], $db_config['password'], $options);
    CreateTables($db);
} catch (PDOException $e) {
    die("Ошибка соединения с базой данных: " . $e->getMessage());
}

// ================= ОБРАБОТКА ЗАПРОСА =================
$sorta = isset($_GET['ptype']) ? $_GET['ptype'] : [];
$s = "Ваш выбор";

if (!empty($sorta)) {
    $s = end($sorta) . "i";

    $db->beginTransaction();
    try {
        // 1. Добавляем голос
        $db->exec("INSERT INTO Votes () VALUES ()"); // MySQL требует пустые скобки
        $votes_id = $db->lastInsertId();

        // 2. Добавляем выбранные дистрибутивы
        $stmt = $db->prepare("INSERT INTO Items (Title, Votes_ID) VALUES (?, ?)");
        foreach ($sorta as $item) {
            $stmt->execute([$item, $votes_id]);
        }
        $db->commit();
    } catch (Exception $e) {
        $db->rollBack();
        die("Ошибка SQL: " . $e->getMessage());
    }
}

// 3. Получаем агрегированные данные
$stmt = $db->query("SELECT Title, COUNT(Votes_ID) AS CountID FROM Items GROUP BY Title");
$result = $stmt->fetchAll();

$x = []; $y = [];
foreach ($result as $row) {
    $x[] = $row['Title'];
    $y[] = (int)$row['CountID'];
}

// 4. Генерируем график
$image = MakePlot_b64($x, $y);

// ================= ВЫВОД РЕЗУЛЬТАТА =================
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результаты</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        img { max-width: 100%; border: 1px solid #ccc; padding: 10px; background: #f9f9f9; }
        a { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007BFF; color: white; text-decoration: none; border-radius: 5px; }
        a:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars($s) ?></h1>
    <img src="<?= $image ?>" alt="График голосования">
    <br>
    <a href="index.php">← Вернуться к анкете</a>
</body>
</html>