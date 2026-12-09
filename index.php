<?php

require_once __DIR__ . '/src/Entity/User.php';
require_once __DIR__ . '/src/Entity/Ticket.php';
require_once __DIR__ . '/src/Entity/Technician.php';
require_once __DIR__ . '/src/Entity/Comment.php';
require_once __DIR__ . '/src/Entity/Client.php';
require_once __DIR__ . '/src/Contract/NotifiableInterface.php';

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}


echo "=== bienvenue dans le projet HelpDesk ===" . PHP_EOL . PHP_EOL;

//crée utilisateur
$Client = new Client(1, 'Martin', 'Sophie', 'sophie.martin@exemple.fr');
$Client2 = new Client(1, 'Sofia', 'POliz', 'sofiapoliz@exemple.fr');


$Client->display();
echo PHP_EOL;

// 1 Création des tickets
$tickets = [
    new Ticket(1, 'Ordinateur ne démarre plus', 'Le PC reste sur un écran noir.', 'haute', 'ouvert', $Client),
    new Ticket(2, 'Problème de connexion Wi-Fi', 'Le Wi-Fi se coupe toutes les 10 minutes.', 'normale', 'ouvert', $Client),
    new Ticket(3, 'Accès à la messagerie impossible', 'Message d\'erreur à la connexion.', 'critique', 'ouvert', $Client2),
    new Ticket(4, 'Souris en panne', 'La souris ne répond plus.', 'basse', 'ouvert', $Client2),
];
displayNotification($tickets[0]);

// Création des commentaires
$comment1 = new Comment(1, "J'ai essayé de redémarrer le PC, sans succès.", $Client, 1);
displayNotification($comment1);
$comment2 = new Comment(2, "Le problème semble venir de l'alimentation.", $Client, 1);
$comment3 = new Comment(3, "J'ai essayé de redémarrer le PC.", $Client2, 1);
$comment4 = new Comment(4, "J'ai essayé de redémarrer le PC, ça ne marche pas", $Client2, 1);
$comment12 = new Comment(5, "J'ai meme tenté de rebrancher le cable", $Client2, 1);
displayNotification($comment12);

// Ajout des commentaires au premier ticket
$tickets[0]->addComment($comment1);
$tickets[1]->addComment($comment2);
$tickets[2]->addComment($comment3);
$tickets[3]->addComment($comment4);
$tickets[3]->addComment($comment12);


// Affichage des commentaires
foreach ($tickets[0]->getComments() as $comment) {
    $comment->display();
}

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
// Création d'un technicien
$technician = new Technician(
    2,
    'Dupont',
    'Thomas',
    'thomas@gmail.com',
    'Réseau'
);

$technician2 = new Technician(
    2,
    'Matz',
    'mike',
    'matzmike@gmail.com',
    'Réseau'
);

// Affectation au ticket
$tickets[0]->assignTo($technician);
$tickets[1]->assignTo($technician2);
$tickets[2]->assignTo($technician2);

echo "--- Après affectation des techniciens ---" . PHP_EOL;

foreach ($tickets as $ticket) {
    $ticket->display();
}

$tickets[0]->unassign();

echo "--- Après désaffectation ---" . PHP_EOL;

foreach ($tickets as $ticket) {
    $ticket->display();
}
echo $Client->getRole() . PHP_EOL;
echo $technician->getRole() . PHP_EOL;