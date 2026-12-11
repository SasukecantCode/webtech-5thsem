<?php
// TERMINAL-ONLY INSTALLER: php News_project/setup.php
// Creates a separate database, limited application DB user, and starter articles.
// It does not use or modify the unrelated root connect.php or its guest table.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/server/database.php';

// Hidden prompts prevent passwords appearing on screen. Always restore terminal echo.
function prompt(string $label, string $default = '', bool $secret = false): string
{
    fwrite(STDOUT, $label . ($default !== '' ? " [$default]" : '') . ': ');
    if ($secret) system('stty -echo');
    try {
        $line = fgets(STDIN);
        if ($line === false) throw new RuntimeException('Input cancelled.');
        $value = rtrim($line, "\r\n");
    } finally {
        if ($secret) { system('stty echo'); fwrite(STDOUT, "\n"); }
    }
    return $value === '' ? $default : $value;
}

try {
    // Reruns verify the existing installation instead of replacing accounts or passwords.
    $configFile = __DIR__ . '/server/config.local.php';
    if (is_file($configFile)) {
        $config = require $configFile;
        $db = database($config);
        $count = $db->query('SELECT COUNT(*) FROM articles')->fetchColumn();
        echo "Already configured: $count articles in chanaya_times. No records changed.\n";
        try {
            // ID 0 is never a real article, so this checks DELETE access without removing data.
            $db->exec('DELETE FROM articles WHERE id = 0');
            echo "Article deletion is enabled.\n";
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) !== 1142) throw $error;
            $username = $config['username'];
            echo "Enable the Delete button by running this in phpMyAdmin as a MariaDB administrator:\n";
            echo "GRANT DELETE ON chanaya_times.articles TO '$username'@'localhost';\n";
        }
        exit;
    }
    $host = 'localhost'; // Matches the local MariaDB service started by your Makefile.
    $dbUser = prompt('MariaDB setup user', 'root');
    $dbPassword = prompt('MariaDB password (Enter if socket login)', '', true);

    // The setup user needs CREATE DATABASE/USER and GRANT permissions only during installation.
    $root = new PDO("mysql:host=$host;charset=utf8mb4", $dbUser, $dbPassword,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $root->exec('CREATE DATABASE IF NOT EXISTS chanaya_times CHARACTER SET utf8mb4');
    $root->exec('USE chanaya_times');
    $root->exec(file_get_contents(__DIR__ . '/database/schema.sql'));

    // Seed only an empty article table; rerunning never replaces existing article content.
    $root->beginTransaction();
    if ((int)$root->query('SELECT COUNT(*) FROM articles')->fetchColumn() === 0) {
        $insert = $root->prepare('INSERT INTO articles (title, category, author, excerpt, content) VALUES (?, ?, ?, ?, ?)');
        foreach (json_decode(file_get_contents(__DIR__ . '/database/seed.json'), true, 512, JSON_THROW_ON_ERROR) as $article) {
            $insert->execute(array_map(fn($key) => $article[$key], ['title', 'category', 'author', 'excerpt', 'content']));
        }
    }
    $root->commit();

    // A randomly named app account avoids changing any existing MariaDB user.
    // It can read/add/edit/delete this site's records, not manage databases or users.
    $appUser = 'chanaya_' . bin2hex(random_bytes(4));
    $appPassword = bin2hex(random_bytes(24));
    $account = $root->quote($appUser) . "@'localhost'";
    $root->exec('CREATE USER ' . $account . ' IDENTIFIED BY ' . $root->quote($appPassword));
    $root->exec("GRANT SELECT, INSERT, UPDATE, DELETE ON chanaya_times.* TO $account");
    $config = ['host' => $host, 'port' => 3306, 'database' => 'chanaya_times', 'username' => $appUser, 'password' => $appPassword];
    database($config)->query('SELECT 1');

    // Apache needs read access to this PHP file. It returns settings, never prints them.
    $contents = "<?php\n// Generated server-only connection settings. Do not commit this file.\nreturn " . var_export($config, true) . ";\n";
    if (file_put_contents($configFile, $contents, LOCK_EX) === false) throw new RuntimeException('Could not write config.local.php.');
    chmod($configFile, 0644);
    echo "Installed chanaya_times. Tables: articles, users.\nManage articles is available without a login for now.\n";
} catch (Throwable $error) {
    if (isset($root) && $root->inTransaction()) $root->rollBack();
    fwrite(STDERR, "Setup failed: " . $error->getMessage() . "\n");
    exit(1);
}
