<?php
// Returns the list of systems from [web_redirector_db].[dbo].[web_tbl] as JSON.
include '../common/db_connection.php';   // must expose PDO $conn_redirector
header('Content-Type: application/json');

try {
    $stmt = $conn->query("
        SELECT id, web_name, system_link, category, department
        FROM [web_redirector_db].[dbo].[web_tbl]
        WHERE web_name IS NOT NULL AND system_link IS NOT NULL
        ORDER BY web_name
    ");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    echo json_encode([]);
}
