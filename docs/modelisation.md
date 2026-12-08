# Organisation du Helpdesk (Jour 1)

## Les différents objets

| Objet | Informations | Actions possibles |
|---|---|---|
| Ticket | id, title, description, priority, status, (createdAt) | afficher les détails, changer le titre, modifier la priorité, changer le statut, clôturer |
| Utilisateur | id, nom, prénom, email | consulter les informations, modifier l'adresse email |

## Les règles à respecter

- Les priorités disponibles sont : basse, normale, haute et critique.
- Les statuts possibles sont : ouvert, en_cours et ferme.
- Le titre doit obligatoirement contenir du texte et ne peut pas être uniquement composé d'espaces.
- Les informations d'un ticket doivent uniquement être modifiées à l'aide de ses méthodes publiques.

## Différence entre les données et les actions

- Les **propriétés** correspondent aux informations enregistrées dans un objet (par exemple : son titre).
- Les **méthodes** correspondent aux différentes actions que l'objet peut effectuer (par exemple : fermer un ticket).