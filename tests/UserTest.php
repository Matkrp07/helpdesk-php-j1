
<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';

// Création des objets
$client = new Client(1, 'Martin', 'Sophie', 'sophie@gmail.com');

$technician = new Technician(2, 'Dupont', 'Thomas', 'thomas@gmail.com', 'Réseau');

// Vérification des méthodes héritées de User
echo "=== Méthodes héritées ===" . PHP_EOL;

echo $client->getId() . PHP_EOL;
echo $client->getNom() . PHP_EOL;
echo $client->getPrenom() . PHP_EOL;
echo $client->getEmail() . PHP_EOL;

echo $technician->getId() . PHP_EOL;
echo $technician->getNom() . PHP_EOL;
echo $technician->getPrenom() . PHP_EOL;
echo $technician->getEmail() . PHP_EOL;

// Vérification des comportements spécifiques
echo PHP_EOL . "=== Méthodes spécifiques ===" . PHP_EOL;

echo "Rôle du client : " . $client->getRole() . PHP_EOL;
echo "Rôle du technicien : " . $technician->getRole() . PHP_EOL;
echo "Spécialité : " . $technician->getSpeciality() . PHP_EOL;
