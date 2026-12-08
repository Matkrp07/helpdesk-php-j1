# Helpdesk PHP – Jour 1

## Présentation
Application interne de gestion des tickets informatiques, développée en PHP
orienté objet. Le Jour 1 pose le socle métier : les classes `Ticket` et `Utilisateur`.

## Prérequis
-PHP 8.4
-Git

## Version de PHP
PHP 8.4.28

## Exécution
    php index.php

Tests :

    php tests/test-ticket.php

## Fonctionnalités
-Création de tickets (propriétés typées et encapsulées)
-Affichage, modification du titre, de la priorité et de l'état
-Fermeture d'un ticket
-Validation des priorités (basse, normale, haute, critique) et des états
  (ouvert, en_cours, ferme)
- Refus des titres vides via `InvalidArgumentException`
-Classe `Utilisateur` avec validation de l'e-mail

## Difficultés rencontrées
- juste au niveau du code sinon niveau logique j'ai pas eu trop trop de mal.