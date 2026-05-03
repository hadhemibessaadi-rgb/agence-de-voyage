<?php

function getDatabaseConnection()
{
    $dataDir = __DIR__ . '/../data';

    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0777, true);
    }

    $dbPath = $dataDir . '/azura.sqlite';
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS submissions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            form_type TEXT NOT NULL,
            fullname TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT NOT NULL,
            hotel TEXT,
            arrival_date TEXT,
            departure_date TEXT,
            pension TEXT,
            people_count INTEGER,
            room_style TEXT,
            destination TEXT,
            travel_date TEXT,
            message TEXT,
            client_ip TEXT,
            user_agent TEXT,
            created_at TEXT NOT NULL
        )'
    );

    return $pdo;
}

function saveSubmission(array $data, $formType)
{
    $pdo = getDatabaseConnection();

    $stmt = $pdo->prepare(
        'INSERT INTO submissions (
            form_type,
            fullname,
            email,
            phone,
            hotel,
            arrival_date,
            departure_date,
            pension,
            people_count,
            room_style,
            destination,
            travel_date,
            message,
            client_ip,
            user_agent,
            created_at
        ) VALUES (
            :form_type,
            :fullname,
            :email,
            :phone,
            :hotel,
            :arrival_date,
            :departure_date,
            :pension,
            :people_count,
            :room_style,
            :destination,
            :travel_date,
            :message,
            :client_ip,
            :user_agent,
            :created_at
        )'
    );

    $stmt->execute([
        ':form_type' => $formType,
        ':fullname' => $data['fullname'],
        ':email' => $data['email'],
        ':phone' => $data['phone'],
        ':hotel' => $data['hotel'] !== '' ? $data['hotel'] : null,
        ':arrival_date' => $data['arrivalDate'] !== '' ? $data['arrivalDate'] : null,
        ':departure_date' => $data['departureDate'] !== '' ? $data['departureDate'] : null,
        ':pension' => $data['pension'] !== '' ? $data['pension'] : null,
        ':people_count' => $data['peopleCount'] !== '' ? (int) $data['peopleCount'] : null,
        ':room_style' => $data['roomStyle'] !== '' ? $data['roomStyle'] : null,
        ':destination' => $data['destination'] !== '' ? $data['destination'] : null,
        ':travel_date' => $data['travelDate'] !== '' ? $data['travelDate'] : null,
        ':message' => $data['message'] !== '' ? $data['message'] : null,
        ':client_ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ':created_at' => date('Y-m-d H:i:s'),
    ]);
}
