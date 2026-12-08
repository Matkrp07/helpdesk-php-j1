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

summary();