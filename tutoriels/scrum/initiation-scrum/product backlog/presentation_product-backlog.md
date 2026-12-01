---
marp: true
theme: default
size: 16:9
paginate: true
---

<!-- _class: lead -->

![Logo OFPPT](images/ofppt-logo.png) ![Logo SoliCode](images/solicode-logo.png)

# Créer, estimer et ordonner le Product Backlog

### Projet technique : Blog de Publication des Articles

**Présenté par : Tasnime Sahli**  
**Encadré par : ES-Sarraj Fouad**

---

# Plan

1. Comprendre le Product Backlog
2. Estimer les User Stories avec les Story Points
3. Prioriser avec la méthode MoSCoW
4. Organiser le Product Backlog du Blog
5. Définir le MVP
6. Comprendre la DoR et la DoD

---

# 1. Product Backlog

### Définition

Le Product Backlog est une liste organisée des besoins et des fonctionnalités du produit.

### Objectifs

- Organiser les fonctionnalités
- Identifier les besoins des utilisateurs
- Définir les priorités
- Évoluer selon les besoins du projet

**Responsable : Product Owner**

---

# Projet technique : Blog de Publication des Articles

Le projet est un blog qui permet de consulter et de gérer des articles.

### Besoins du produit

- Consulter les articles
- Voir les détails d'un article
- Ajouter un article
- Modifier un article
- Supprimer un article
- Organiser les articles par catégorie

---

# Exemple : User Story

Une User Story décrit un besoin de l'utilisateur.

### Exemple

**En tant que** lecteur,  
**je veux** consulter les articles,  
**afin de** découvrir leur contenu.

### Les 3 parties

- En tant que → Qui ?
- Je veux → Quoi ?
- Afin de → Pourquoi ?

---

# 2. Estimation avec les Story Points

### Définition

Les Story Points permettent d'estimer l'effort nécessaire pour réaliser une User Story.

L'estimation prend en compte :

- La complexité
- La quantité de travail
- L'incertitude

**Les Story Points ne représentent pas des heures.**

---

# Suite de Fibonacci

| Points | Effort |
|---:|---|
| 1 | Très simple |
| 2 | Simple |
| 3 | Moyen |
| 5 | Complexe |
| 8 | Très complexe |

### Échelle utilisée

**1 · 2 · 3 · 5 · 8**

Plus une User Story est complexe, plus son estimation peut être élevée.

---

# Exemple d'estimation — Blog

| User Story | SP | Effort |
|---|---:|---|
| Consulter les articles | 3 | Moyen |
| Voir un article | 2 | Simple |
| Ajouter un article | 5 | Complexe |
| Modifier un article | 3 | Moyen |
| Gestion des catégories | 5 | Complexe |

Les Story Points sont estimés par l'équipe.

---

# 3. Priorisation MoSCoW

MoSCoW permet de classer les fonctionnalités selon leur importance.

| Priorité | Signification |
|---|---|
| Must | Indispensable |
| Should | Important |
| Could | Facultatif |
| Won't | Pas dans cette version |

Cette méthode permet de choisir les fonctionnalités les plus importantes.

---

# Exemple MoSCoW — Blog

| Fonctionnalité | Priorité |
|---|---|
| Consulter les articles | Must |
| Voir les détails d'un article | Must |
| Ajouter un article | Must |
| Modifier un article | Should |
| Supprimer un article | Should |
| Filtrer par catégorie | Could |
| Ajouter des commentaires | Won't |

Les priorités peuvent évoluer selon les besoins du projet.

---

# 4. Product Backlog — Blog

| ID | User Story | SP | Priorité |
|---|---|---:|---|
| US01 | Consulter les articles | 3 | Must |
| US02 | Voir le détail d'un article | 2 | Must |
| US03 | Ajouter un article | 5 | Must |
| US04 | Modifier un article | 3 | Should |
| US05 | Supprimer un article | 2 | Should |

---

# Product Backlog — Suite

| ID | User Story | SP | Priorité |
|---|---|---:|---|
| US06 | Filtrer par catégorie | 3 | Could |
| US07 | Consulter les articles par rédacteur | 3 | Could |
| US08 | Ajouter des commentaires | 8 | Won't |

### Le Product Backlog est évolutif.

Le Product Owner peut modifier l'ordre et les priorités selon les besoins.

---

# 5. MVP — Minimum Viable Product

### Définition

Le MVP est la première version simple et utile du produit.

Il contient les fonctionnalités essentielles pour apporter une première valeur à l'utilisateur.

### MVP proposé — Blog

- US01 : Consulter les articles — 3 SP
- US02 : Voir le détail d'un article — 2 SP
- US03 : Ajouter un article — 5 SP

**Total : 10 Story Points**

---

# Pourquoi choisir un MVP ?

- Commencer par les fonctionnalités essentielles
- Éviter les fonctionnalités secondaires
- Tester le produit rapidement
- Obtenir des retours
- Améliorer le produit progressivement

**Le MVP n'est pas le produit complet.**

---

# 6. Definition of Ready — DoR

### Définition

La DoR définit les conditions nécessaires avant de commencer une User Story.

### Une User Story est prête si :

- Elle est claire et compréhensible
- Le besoin est identifié
- Les critères d'acceptation sont définis
- Les dépendances sont identifiées
- L'estimation est validée

### Question

**Est-ce que cette User Story est prête à être développée ?**

---

# Definition of Done — DoD

### Définition

La DoD définit les conditions nécessaires pour considérer une User Story comme terminée.

### Une User Story est terminée si :

- Le développement est terminé
- Les critères d'acceptation sont respectés
- Les tests fonctionnels sont réussis
- Les données sont correctement traitées
- Aucun défaut bloquant n'est connu
- Le code est relu et intégré

---

# DoR ≠ DoD

| DoR | DoD |
|---|---|
| Avant le travail | À la fin du travail |
| Story prête | Story terminée |
| Conditions de démarrage | Conditions de finition |
| Peut-on commencer ? | Est-ce terminé ? |

**DoR : Ready**  
**DoD : Done**

---

<!-- _class: lead -->

# Conclusion

- Product Backlog organisé
- Effort estimé avec les Story Points
- Priorités définies avec MoSCoW
- MVP identifié
- DoR et DoD définies

### Le Blog avance fonctionnalité par fonctionnalité.
