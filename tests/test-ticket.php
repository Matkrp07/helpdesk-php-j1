
<?php

// Chargement des classes
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

// Création des objets
$user = new User(1, 'Martin', 'Sophie', 'sophie@gmail.com');

$technician = new Technician(
    2,
    'Dupont',
    'Thomas',
    'thomas@gmail.com',
    'Réseau'
);

$ticket = new Ticket(
    1,
    'Problème Wi-Fi',
    'Le Wi-Fi ne fonctionne plus.',
    'haute',
    'ouvert',
    $user
);

// 1. Vérifier le créateur du ticket
assert($ticket->getCreator() === $user);

// 2. Vérifier qu'un ticket sans affectation retourne null
assert($ticket->getAssignedTechnician() === null);

// 3. Affecter un technicien
$ticket->assignTo($technician);

// Vérifier le technicien affecté
assert($ticket->getAssignedTechnician() === $technician);

// 4. Créer deux commentaires
$comment1 = new Comment(1, 'Premier commentaire', $user);
$comment2 = new Comment(2, 'Deuxième commentaire', $technician);

// Ajouter les commentaires au ticket
$ticket->addComment($comment1);
$ticket->addComment($comment2);

// 5. Vérifier le nombre de commentaires
assert(count($ticket->getComments()) === 2);

// 6. Vérifier que les commentaires récupérés sont les bons
$comments = $ticket->getComments();

assert($comments[0] === $comment1);
assert($comments[1] === $comment2);

echo "Tous les tests ont été réussis !" . PHP_EOL;
$ticket = new Ticket(12, "Connexion impossible", "Description du problème", "normale");

echo $ticket->getNotificationMessage();