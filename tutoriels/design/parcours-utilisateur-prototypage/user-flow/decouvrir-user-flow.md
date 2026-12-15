# Comprendre le User Flow

## 1. Objectif

Représenter le parcours suivi par un utilisateur dans l'application Blog des Lauréats.

## 2. Scénario principal

Le visiteur ouvre le site, arrive sur la page d'accueil, recherche un article et consulte son détail si l'article existe.

## 3. Diagramme Mermaid

```mermaid
flowchart TD
    A[Ouvrir le site] --> B[Page d'accueil]
    B --> C[Saisir un mot-clé]
    C --> D[Lancer la recherche]
    D --> E{Champ vide ?}
    E -->|Oui| F[Demander une saisie]
    F --> C
    E -->|Non| G{Article trouvé ?}
    G -->|Oui| H[Afficher les résultats]
    H --> I[Consulter le détail de l'article]
    G -->|Non| J[Aucun article trouvé]
    J --> C
```

## 4. Cas particuliers

- Recherche vide : demander une saisie.
- Article trouvé : afficher les résultats.
- Aucun article : afficher un Empty State.

## 5. Conclusion

Le User Flow permet de comprendre le parcours de l'utilisateur avant de créer les maquettes du Blog des Lauréats.