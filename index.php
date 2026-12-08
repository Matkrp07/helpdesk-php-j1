<?php

require_once __DIR__ . '/src/Ticket.php';
require_once __DIR__ . '/src/Utilisateur.php';

echo "=== bienvenue dans le projet HelpDesk ===" . PHP_EOL . PHP_EOL;

//crée utilisateur
$user = new Utilisateur(1, 'Martin', 'Sophie', 'sophie.martin@exemple.fr');

$user->display();
echo PHP_EOL;

// 1 Création des tickets
$tickets = [
    new Ticket(1, 'Ordinateur ne démarre plus', 'Le PC reste sur un écran noir.', 'haute', 'ouvert'),
    new Ticket(2, 'Problème de connexion Wi-Fi', 'Le Wi-Fi se coupe toutes les 10 minutes.', 'normale', 'ouvert'),
    new Ticket(3, 'Accès à la messagerie impossible', 'Message d\'erreur à la connexion.', 'critique', 'ouvert'),
    new Ticket(4, 'Souris en panne', 'La souris ne répond plus.', 'basse', 'ouvert'), 

];

// 2 Affichage initial
echo "--- État initial ---" . PHP_EOL;
foreach ($tickets as $ticket) {
    $ticket->display();
}

// 3 Modifications via les méthodes publiques
$tickets[1]->changePriority('haute');
$tickets[2]->changeTitle('Messagerie inaccessible depuis ce matin');
$tickets[0]->close();

// 4 Tentative de valeur invalide
try {
    $tickets[1]->changePriority('urgente++');
} catch (InvalidArgumentException $e) {
    echo "Erreur attendue : " . $e->getMessage() . PHP_EOL . PHP_EOL;
}

// 5 Affichage final
echo "--- État final ---" . PHP_EOL;
foreach ($tickets as $ticket) {
    $ticket->display();
}