
<?php

// Chargement des classes
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Client.php';

echo "=== Démonstration des relations HelpDesk ===" . PHP_EOL . PHP_EOL;

// 1. Création d'un utilisateur
$client = new Client(
    1,
    'Martin',
    'Sophie',
    'sophie.martin@exemple.fr'
);

$client2 = new Client(
   2,
   'Mat',
   'JSP',
   'matis.jsp@test.fr'
);

// 2. Création d'un technicien
$technician = new Technician(
    1,
    'matis',
    'test',
    'matis.jsp@test.fr',
    'Réseau'
);

// 3. Création d'un ticket appartenant à l'utilisateur

$ticket = new Ticket(
    1,
    'Problème de connexion Wi-Fi',
    'Le Wi-Fi se coupe toutes les 10 minutes.',
    'normale',
    'ouvert',
    $client
);

$ticket2 = new Ticket(
    2,
    'Accès à la messagerie impossible',
    'Message d\'erreur à la connexion.',
    'critique',
    'ouvert',
    $client2
);

// 4. Affectation du ticket au technicien
$ticket->assignTo($technician);

// 5. Création de deux commentaires
$comment1 = new Comment(
    1,
    "J'ai essayé de redémarrer le PC, sans succès.",
    $client
);

$comment2 = new Comment(
    2,
    "Je vais vérifier la carte réseau.",
    $technician
);

$comment3 = new Comment(
    3,
    "Je n'arrive toujours pas à accéder à ma messagerie.",
    $client2
);

$comment4 = new Comment(
    4,
    "Je vais vérifier le réseau de l'appareil",
    $technician
);


// 6. Association des commentaires au ticket
$ticket->addComment($comment1);
$ticket->addComment($comment2);
$ticket2->addComment($comment3);
$ticket2->addComment($comment4);

// 7. Affichage des informations du ticket
$ticket->display();
$ticket2->display();
