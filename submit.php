<?php
session_start();
date_default_timezone_set('Africa/Tunis');

require_once __DIR__ . '/includes/database.php';

function clean($value)
{
    return htmlspecialchars(trim((string) $value), ENT_QUOTES, 'UTF-8');
}

function readPost($key, $default = '')
{
    return clean($_POST[$key] ?? $default);
}

function isValidCsrfToken($token)
{
    if (!is_string($token) || $token === '') {
        return false;
    }

    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

function getBaseData()
{
    return [
        'fullname' => readPost('fullname'),
        'email' => readPost('email'),
        'phone' => readPost('phone'),
        'hotel' => readPost('hotel'),
        'arrivalDate' => readPost('arrivalDate'),
        'departureDate' => readPost('departureDate'),
        'pension' => readPost('pension'),
        'peopleCount' => readPost('peopleCount'),
        'roomStyle' => readPost('roomStyle'),
        'destination' => readPost('destination'),
        'travelDate' => readPost('travelDate'),
        'message' => readPost('message'),
    ];
}

function validateCommon(array $data)
{
    $errors = [];

    if (strlen($data['fullname']) < 3) {
        $errors[] = 'Nom complet invalide.';
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email invalide.';
    }

    if (!preg_match('/^\d{8,15}$/', $data['phone'])) {
        $errors[] = 'Telephone invalide (8 a 15 chiffres).';
    }

    return $errors;
}

function validateReservation(array $data)
{
    $errors = [];

    if ($data['hotel'] === '') {
        $errors[] = 'Hotel obligatoire.';
    }

    if (!isTodayOrFutureDate($data['arrivalDate'])) {
        $errors[] = "Date d'arrivee invalide.";
    }

    if ($data['departureDate'] === '' || strtotime($data['departureDate']) <= strtotime($data['arrivalDate'])) {
        $errors[] = 'Date de sortie invalide.';
    }

    if ($data['pension'] === '') {
        $errors[] = 'Pension obligatoire.';
    }

    if (!preg_match('/^\d+$/', $data['peopleCount']) || (int) $data['peopleCount'] < 1 || (int) $data['peopleCount'] > 12) {
        $errors[] = 'Nombre de personnes invalide (1 a 12).';
    }

    if ($data['roomStyle'] === '') {
        $errors[] = 'Style de chambre obligatoire.';
    }

    return $errors;
}

function validateContact(array $data)
{
    $errors = [];

    if ($data['destination'] === '') {
        $errors[] = 'Destination obligatoire.';
    }

    if (!isTodayOrFutureDate($data['travelDate'])) {
        $errors[] = 'Date de depart invalide.';
    }

    if (strlen($data['message']) < 10) {
        $errors[] = 'Message trop court.';
    }

    return $errors;
}

function isTodayOrFutureDate($dateValue)
{
    if (!is_string($dateValue) || $dateValue === '') {
        return false;
    }

    $selectedDate = DateTime::createFromFormat('Y-m-d', $dateValue);

    if (!$selectedDate) {
        return false;
    }

    $today = new DateTime('today');
    $selectedDate->setTime(0, 0, 0);

    return $selectedDate >= $today;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = readPost('formType', 'contact');
    $isReservation = ($formType === 'reservation');
    $csrfToken = $_POST['csrfToken'] ?? '';
    $honeypot = readPost('website');

    $data = getBaseData();

    $backFormPage = $isReservation ? 'reservation.html' : 'contact.html';
    $resultTitle = $isReservation ? 'Resultat de la reservation' : 'Resultat de la demande';
    $successMessage = $isReservation
        ? 'Votre reservation a bien ete envoyee.'
        : 'Votre demande a bien ete envoyee.';

    $errors = validateCommon($data);

    if ($honeypot !== '') {
        $errors[] = 'Requete non valide.';
    }

    if (!isValidCsrfToken($csrfToken)) {
        $errors[] = 'Session expiree ou requete non valide. Recharge la page et reessaie.';
    }

    if ($isReservation) {
        $errors = array_merge($errors, validateReservation($data));
    } else {
        $errors = array_merge($errors, validateContact($data));
    }

    if (empty($errors)) {
        try {
            saveSubmission($data, $formType);
        } catch (Throwable $e) {
            $errors[] = 'Erreur technique: impossible d\'enregistrer votre demande pour le moment.';
        }
    }

    $_SESSION['submitFlash'] = [
        'formType' => $formType,
        'isReservation' => $isReservation,
        'data' => $data,
        'errors' => $errors,
        'backFormPage' => $backFormPage,
        'resultTitle' => $resultTitle,
        'successMessage' => $successMessage,
    ];

    header('Location: submit.php?result=1');
    exit;
}

if (!isset($_SESSION['submitFlash'])) {
    header('Location: index.html');
    exit;
}

$flash = $_SESSION['submitFlash'];
unset($_SESSION['submitFlash']);

$formType = $flash['formType'];
$isReservation = (bool) $flash['isReservation'];
$data = $flash['data'];
$errors = $flash['errors'];
$backFormPage = $flash['backFormPage'];
$resultTitle = $flash['resultTitle'];
$successMessage = $flash['successMessage'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $resultTitle ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="section container">
        <h3><?= $resultTitle ?></h3>

        <?php if (!empty($errors)): ?>
            <p class="status bad">Le formulaire contient des erreurs :</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
            <p><a class="btn" href="<?= $backFormPage ?>">Retour au formulaire</a></p>
        <?php else: ?>
            <p class="status ok">Merci <?= $data['fullname'] ?>. <?= $successMessage ?></p>
            <p>Resume de votre demande :</p>
            <ul>
                <li><strong>Email :</strong> <?= $data['email'] ?></li>
                <li><strong>Telephone :</strong> <?= $data['phone'] ?></li>
                <?php if ($isReservation): ?>
                    <li><strong>Hotel :</strong> <?= $data['hotel'] ?></li>
                    <li><strong>Date d'arrivee :</strong> <?= $data['arrivalDate'] ?></li>
                    <li><strong>Date de sortie :</strong> <?= $data['departureDate'] ?></li>
                    <li><strong>Pension :</strong> <?= $data['pension'] ?></li>
                    <li><strong>Nombre de personnes :</strong> <?= $data['peopleCount'] ?></li>
                    <li><strong>Style de chambre :</strong> <?= $data['roomStyle'] ?></li>
                <?php else: ?>
                    <li><strong>Destination :</strong> <?= $data['destination'] ?></li>
                    <li><strong>Date de depart :</strong> <?= $data['travelDate'] ?></li>
                <?php endif; ?>
                <?php if ($data['message'] !== ''): ?>
                    <li><strong>Message :</strong> <?= $data['message'] ?></li>
                <?php endif; ?>
            </ul>
            <p><a class="btn" href="index.html">Retour a l'accueil</a></p>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <div class="container footer-grid">
            <section>
                <h4>Contact</h4>
                <p>Azura Travel Tunisie</p>
                <p>Mail: <a href="mailto:contact@azuratravel.tn">contact@azuratravel.tn</a></p>
                <p>Service client: Lun-Sam, 8h00 - 20h00</p>
            </section>

            <section>
                <h4>Nos agences</h4>
                <ul>
                    <li>📍 Tunis Centre - Avenue Habib Bourguiba</li>
                    <li>📍 Sousse - Route Touristique</li>
                    <li>📍 Sfax - Centre Ville</li>
                </ul>
            </section>

            <section>
                <h4>Telephones Tunisie</h4>
                <ul>
                    <li>☎ Fixe: <a href="tel:+21671123456">+216 71 123 456</a></li>
                    <li>☎ Mobile: <a href="tel:+21620123456">+216 20 123 456</a></li>
                    <li>☎ Urgence voyage: <a href="tel:+21699111222">+216 99 111 222</a></li>
                </ul>
            </section>
        </div>
        <p class="copyright">&copy; 2026 Azura Travel. Tous droits reserves.</p>
    </footer>
</body>
</html>
