<?php


require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/helpers.php';

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    "Le PC de l'utilisateur reste sur un écran noir au démarrage.",
    'haute',
    'ouvert'
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    'Le mot de passe est refusé à la connexion à la messagerie.',
    'normale',
    'ouvert'
);

echo 'Ticket 1 : ' . $ticket1->getTitle() . ' (id ' . $ticket1->getId() . ')' . PHP_EOL;
echo 'Ticket 2 : ' . $ticket2->getTitle() . ' (id ' . $ticket2->getId() . ')' . PHP_EOL . PHP_EOL;

check('T01 - un ticket est instancié', $ticket1 instanceof Ticket);
check('T02 - les identifiants sont différents', $ticket1->getId() !== $ticket2->getId());
check('T02 - les titres sont différents', $ticket1->getTitle() !== $ticket2->getTitle());
check('T02 - les priorités sont indépendantes', $ticket1->getPriority() === 'haute' && $ticket2->getPriority() === 'normale');

$ticket1->changeTitle('Ordinateur en panne');
check('Modifier le ticket 1 ne modifie pas le ticket 2', $ticket2->getTitle() === "Impossible d'accéder à la messagerie");
check('Le ticket 1 a bien été modifié', $ticket1->getTitle() === 'Ordinateur en panne');

// partie 3.3.3
echo PHP_EOL . '--- Avant ---' . PHP_EOL;
$ticket3 = new Ticket(3, 'Problème imprimante', 'L\'imprimante ne répond plus.', 'normale', 'ouvert');
$ticket3->display();

$ticket3->changeTitle('Imprimante hors service');
$ticket3->changePriority('haute');
$ticket3->close();

echo '--- Après ---' . PHP_EOL;
$ticket3->display();

check('Le titre est modifié', $ticket3->getTitle() === 'Imprimante hors service');
check('La priorité est modifiée', $ticket3->getPriority() === 'haute');
check('Le ticket est fermé', $ticket3->getStatus() === 'ferme');

// T06 - priorité inconnue
try {
    $ticket3->changePriority('urgente++');
    check('T06 - priorité inconnue refusée', false);
} catch (InvalidArgumentException $e) {
    check('T06 - priorité inconnue refusée', $ticket3->getPriority() === 'haute');
}

// T07 - titre vide
try {
    $ticket3->changeTitle('   ');
    check('T07 - titre vide refusé', false);
} catch (InvalidArgumentException $e) {
    check('T07 - titre vide refusé', $ticket3->getTitle() === 'Imprimante hors service');
}

// T09 - accès à une propriété privée
try {
    $ticket3->priority = 'basse';
    check('T09 - accès direct refusé', false);
} catch (Error $e) {
    check('T09 - accès direct refusé', true);
}

// Priorité « critique » acceptée (demandé au 3.4.6)
$ticket3->changePriority('critique');
check('T05 - priorité critique acceptée', $ticket3->getPriority() === 'critique');

summary();