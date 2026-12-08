
<?php

// Chargement des classes
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

echo "=== Démonstration des relations HelpDesk ===" . PHP_EOL . PHP_EOL;

// 1. Création d'un utilisateur
$user = new User(
    1,
    'Martin',
    'Sophie',
    'sophie.martin@exemple.fr'
);

$user = new User(
   2,
   'Mat',
   'JSP',
   'matis.jsp@test.fr'
);

// 2. Création d'un technicien
$technician = new Technician(
    2,
    'matis',
    'test',
    'matis.jsp@test.fr',
    'Réseau'
);

// 3. Création d'un ticket appartenant à l'utilisateur

$ticket = new Ticket(
    2,
    'Problème de connexion Wi-Fi',
    'Le Wi-Fi se coupe toutes les 10 minutes.',
    'normale',
    'ouvert',
    $user
);

// 4. Affectation du ticket au technicien
$ticket->assignTo($technician);

// 5. Création de deux commentaires
$comment1 = new Comment(
    1,
    "J'ai essayé de redémarrer le PC, sans succès.",
    $user
);

$comment2 = new Comment(
    2,
    "Je vais vérifier la carte réseau.",
    $technician
);

// 6. Association des commentaires au ticket
$ticket->addComment($comment1);
$ticket->addComment($comment2);

// 7. Affichage des informations du ticket
$ticket->display();
