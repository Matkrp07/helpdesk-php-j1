
<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';


function verifier(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException("ÉCHEC : " . $message);
    }

    echo "OK : " . $message . PHP_EOL;
}

// 1. Vérifier qu'on ne peut pas instancier User directement
try {
    $user = new User(1, 'Martin', 'Alice', 'alice@gmail.com');
    verifier(false, "User ne peut pas être instanciée directement");
} catch (Error $e) {
    verifier(true, "User ne peut pas être instanciée directement");
}

// 2. Créer un Client
$client = new Client(
    1,
    'Martin',
    'Alice',
    'alice@gmail.com'
);

// 3. Créer un Technician
$technician = new Technician(
    2,
    'Dupont',
    'Thomas',
    'thomas@gmail.com',
    'Réseau'
);

// 4. Vérifier le nom et l'e-mail du client
verifier($client->getNom() === 'Martin', "Le client possède un nom");
verifier($client->getEmail() === 'alice@gmail.com', "Le client possède un email");

// 5. Vérifier le nom et l'e-mail du technicien
verifier($technician->getNom() === 'Dupont', "Le technicien possède un nom");
verifier($technician->getEmail() === 'thomas@gmail.com', "Le technicien possède un email");

// 6. Vérifier les rôles
verifier($client->getRole() === 'Client', "Le rôle du client est correct");
verifier($technician->getRole() === 'Technicien', "Le rôle du technicien est correct");

// 7. Vérifier la spécialité
verifier($technician->getSpeciality() === 'Réseau', "La spécialité du technicien est correcte");

// 8. Vérifier la compatibilité avec User
function verifierUtilisateur(User $user): bool
{
    return true;
}

verifier(verifierUtilisateur($client), "Client est compatible avec User");
verifier(verifierUtilisateur($technician), "Technician est compatible avec User");

$ticket = new Ticket(
    12,
    "Connexion impossible",
    "Description du problème",
    "normale",
    "ouvert",
    $client
);

echo $ticket->getNotificationMessage();