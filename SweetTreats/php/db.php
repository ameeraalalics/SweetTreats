<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $db = mysqli_connect(getenv('SWEETTREATS_DB_HOST') ?: '127.0.0.1',
        getenv('SWEETTREATS_DB_USER') ?: 'root', getenv('SWEETTREATS_DB_PASSWORD') ?: '',
        'sweettreats_db', (int)(getenv('SWEETTREATS_DB_PORT') ?: 3306));
    mysqli_set_charset($db, 'utf8mb4');
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    http_response_code(503);
    exit('The recipe database is unavailable. Please try again later.');
}
function query(string $sql, string $types = '', mixed ...$values): mysqli_stmt {
    global $db;
    $stmt = mysqli_prepare($db, $sql);
    if ($types !== '') mysqli_stmt_bind_param($stmt, $types, ...$values);
    mysqli_stmt_execute($stmt);
    return $stmt;
}
function rows(string $sql, string $types = '', mixed ...$values): array {
    return query($sql, $types, ...$values)->get_result()->fetch_all(MYSQLI_ASSOC);
}

