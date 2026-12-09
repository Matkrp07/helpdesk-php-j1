# Helpdesk J2

## Description
Projet de système Helpdesk permettant de gérer des tickets informatiques, des utilisateurs, des techniciens et des commentaires.

## Environnement
- PHP 8.4
- Programmation orientée objet (POO)

## Exécution
Depuis le terminal, dans le dossier du projet :

```bash
php index.php
```

## Fonctionnalités réalisées – Jour 2
- Gestion des tickets et des commentaires.
- Ajout et modification des informations des tickets.
- Gestion des utilisateurs et des techniciens.
- Attribution d'un technicien à un ticket.
- Mise en place de l'interface `NotifiableInterface`.
- Utilisation du polymorphisme pour afficher les notifications.

## Tests
Les tests utilisent `assert()` pour vérifier :
- L'implémentation de l'interface par `Ticket` et `Comment`.
- Le retour des messages de notification.
- Le fonctionnement de la fonction polymorphe.
- Le parcours d'une collection d'objets notifiables.

Exécution des tests :

```bash
php -d zend.assertions=1 index.php
```

## Difficultés rencontrées
- Comprendre les interfaces et le polymorphisme.
- Gérer les relations entre les objets.
- Adapter les constructeurs lors de l'ajout de nouvelles propriétés.

## Choix de conception
Le projet utilise la programmation orientée objet. L'interface `NotifiableInterface` permet à plusieurs classes de partager une méthode commune de notification.