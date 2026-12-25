# Diagramme de contexte — Blog des Lauréats

- **Phase :** Analyse
- **Itération :** 1
- **Sprint :** 1

## Diagramme de contexte

```mermaid
usecase-beta
    actor visiteur("Visiteur / Apprenant (Youssef)")
    actor auteur("Lauréat Auteur (Sara)")
    actor moderateur("Modérateur / Admin (Karim)")

    Blog[Blog des Lauréats]

    visiteur -- Consulte les articles -- Blog
    auteur -- Rédige et suit ses articles -- Blog
    moderateur -- Modère les articles et catégories -- Blog
```