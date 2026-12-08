Voici une reformulation avec des mots plus simples et naturels, tout en gardant les mêmes idées techniques.

# Bilan du Jour 1 – Questions de recul

**1. Quelle est la différence entre une classe et un objet ?**

Une classe est un modèle qui définit les caractéristiques et les actions possibles d'un élément (par exemple `Ticket`). Un objet est un élément créé à partir de cette classe avec `new`, qui possède ses propres informations.

**2. Pourquoi peut-on créer plusieurs objets à partir d'une même classe ?**

Parce qu'une classe peut servir plusieurs fois. Chaque création avec `new Ticket(...)` donne un nouvel objet indépendant, avec ses propres données.

**3. Quel est le rôle du constructeur ?**

Le constructeur (`__construct`) se lance automatiquement lorsqu'on crée un objet. Il permet de donner des valeurs de départ à ses propriétés et de vérifier les informations reçues.

**4. À quoi servent les propriétés ?**

Les propriétés permettent de conserver les informations d'un objet, comme son identifiant, son titre, sa priorité ou son état.

**5. Quelle est la différence entre une propriété et une méthode ?**

Une propriété contient une information sur l'objet. Une méthode représente une action que l'objet peut effectuer, comme modifier un titre ou fermer un ticket.

**6. Pourquoi utilise-t-on des propriétés privées ?**

Elles permettent de protéger les informations de l'objet et d'empêcher leur modification directe depuis l'extérieur. Cela évite les erreurs et permet de mieux contrôler les données.

**7. Quel est le rôle d'une méthode publique ?**

Une méthode publique permet d'accéder aux informations d'un objet ou de les modifier. Elle permet aussi de vérifier que les changements respectent les règles prévues.

**8. Pourquoi faut-il contrôler les valeurs reçues par une méthode ?**

Il faut vérifier les informations pour éviter d'enregistrer des données incorrectes, comme un titre vide ou une priorité qui n'existe pas. Si une valeur n'est pas valide, une exception peut être déclenchée.

**9. Quelle différence existe entre une méthode d'instance et une méthode statique ?**

Une méthode d'instance s'utilise directement sur un objet (`$ticket->close()`) et peut accéder à ses informations avec `$this`. Une méthode statique s'utilise directement depuis une classe (`EmailValidator::isValid(...)`) sans avoir besoin de créer un objet.

**10. Pourquoi est-il préférable de séparer la classe Ticket du fichier qui exécute le scénario ?**

Cela permet de mieux organiser le code en donnant un rôle précis à chaque fichier. La classe `Ticket` peut ainsi être utilisée dans plusieurs fichiers sans devoir recopier le même code. Cela rend également le projet plus facile à comprendre et à modifier.