# Planifier, découper et piloter un Sprint de développement

## Projet : Blog de Publication des Articles

### 1. Sprint Goal

**Sprint Goal :** Permettre à l'administrateur d'ajouter un article et de consulter la liste des articles.

Ce Sprint vise à réaliser les fonctionnalités essentielles pour gérer les articles du blog.

---

### 2. Sprint Backlog

| User Story | Story Points |
|---|---:|
| US01 – Ajouter un article | 5 |
| US02 – Consulter les articles | 3 |
| **Total** | **8 SP** |

---

### 3. Découpage en micro-tâches techniques

#### US01 – Ajouter un article

| Tâche | Estimation |
|---|---:|
| Créer le formulaire d'ajout | 2h |
| Valider les données | 1h |
| Développer le traitement PHP | 3h |
| Enregistrer l'article en base de données | 2h |
| **Total** | **8h** |

#### US02 – Consulter les articles

| Tâche | Estimation |
|---|---:|
| Créer l'interface de la liste | 2h |
| Récupérer les articles depuis la base | 2h |
| Afficher les articles | 1h |
| Tester l'affichage | 1h |
| **Total** | **6h** |

---

### 4. Tableau Kanban

Le tableau Kanban permet de visualiser l'avancement des tâches.

| À faire | En cours | À tester | Terminé |
|---|---|---|---|
| Validation | Traitement PHP | Formulaire article | Liste articles |
| Enregistrement DB | | | |

**WIP Limit :** Maximum 2 tâches simultanément dans la colonne « En cours ».

---

### 5. Daily Scrum

Le Daily Scrum est une réunion quotidienne de 15 minutes maximum. Il permet de suivre le travail et d'identifier les obstacles.

Les 3 questions :

- Qu'ai-je fait hier ?
- Que vais-je faire aujourd'hui ?
- Quels sont les obstacles rencontrés ?

**Exemple de blocage :** L'article ne s'enregistre pas dans la base de données.

**Action :** Vérifier la connexion MySQL et le traitement PHP avec l'équipe.

---

### 6. Conclusion

La planification d'un Sprint permet de définir un objectif clair, de choisir les User Stories et de les diviser en petites tâches.

Le Sprint Goal donne une direction, le Sprint Backlog organise le travail, et le Kanban et le Daily Scrum permettent de suivre l'avancement et de résoudre les problèmes.
