<?php
    include '../common/db_connection.php';
    include '../common/sessions.php';
    include '../common/php_functions.php';
    header('Content-type: application/json');

    //
    $post_expected = [
        "username" => null,
        "password" => null
    ];
    foreach ($_POST as $key => $value) {
        $post_expected[$key] = sanitize_input($value);
    }

    $stmt = $conn -> prepare('SELECT * FROM m_accounts WHERE username = :username AND password = :password');
    $stmt -> execute($post_expected);
    $response = [
        "status" => false,
    ];

    if ($data = $stmt -> fetch(PDO::FETCH_ASSOC)) {
        $response['status'] = true;
        $_SESSION['user'] = $data;
    } else {
        //login failed
        $_SESSION['user'] = null;
    }

    echo json_encode($response);
    exit();