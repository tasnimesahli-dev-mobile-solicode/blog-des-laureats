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

1. Objectif de l'atelier
2. Notions fondamentales
3. Product Backlog du Blog
4. MVP proposé
5. Definition of Ready (DoR)
6. Definition of Done (DoD)

---

# 1. Objectif de l'atelier

L'objectif est de transformer les besoins du Blog en User Stories organisées, estimées et priorisées.

Ce travail permet à l'équipe de :

- Comprendre les besoins du produit
- Organiser les fonctionnalités
- Estimer l'effort
- Identifier les priorités
- Définir les conditions de qualité

---

# Présentation du projet

## Blog de Publication des Articles

Le projet permet de publier, consulter et gérer des articles.

### Entités principales

- **Article** : contenu publié sur le Blog.
- **Rédacteur** : personne qui rédige les articles.
- **Catégorie** : classification des articles.

### Besoin principal

Permettre aux lecteurs de consulter les articles et aux responsables de gérer leur contenu.

---

# 2. Product Backlog

### Définition

Le Product Backlog est une liste ordonnée et évolutive de tous les besoins et fonctionnalités du produit.

### Objectifs

- Organiser le travail
- Identifier les besoins
- Définir les priorités
- Ajouter ou modifier les fonctionnalités

**Responsable : Product Owner**

Le Product Backlog évolue selon les besoins du produit.

---

# User Story

Une User Story exprime un besoin du point de vue de l'utilisateur.

### Formulation

> En tant que [rôle], je veux [besoin] afin de [valeur / objectif].

### Exemple — Blog

En tant que **lecteur**,  
je veux **consulter les articles**,  
afin de **découvrir leur contenu**.

### Les 3 parties

- En tant que → Qui ?
- Je veux → Quoi ?
- Afin de → Pourquoi ?

---

# Story Points

Les Story Points mesurent l'effort relatif d'une User Story.

L'équipe compare les stories selon :

- La complexité
- La quantité de travail
- Les incertitudes
- Les vérifications nécessaires

**Les Story Points ne sont pas des heures ni des jours.**

---

# Suite de Fibonacci

| Story Points | Interprétation |
|---:|---|
| 1 | Très simple |
| 2 | Simple |
| 3 | Effort moyen |
| 5 | Complexe |
| 8 | Très complexe |

### Échelle utilisée

**1 · 2 · 3 · 5 · 8**

Plus une story est complexe ou incertaine, plus son estimation peut être élevée.

---

# Exemple d'estimation — Blog

| User Story | SP | Effort |
|---|---:|---|
| Consulter les articles | 3 | Moyen |
| Voir le détail d'un article | 2 | Simple |
| Ajouter un article | 5 | Complexe |
| Modifier un article | 3 | Moyen |
| Gérer les catégories | 5 | Complexe |

Les estimations sont proposées pour l'exercice et doivent être validées par l'équipe.

---

# Méthode MoSCoW

MoSCoW permet de classer les fonctionnalités selon leur importance.

| Priorité | Signification |
|---|---|
| Must Have | Indispensable |
| Should Have | Important |
| Could Have | Facultatif |
| Won't Have | Pas dans cette version |

Cette méthode aide l'équipe à choisir les fonctionnalités à réaliser en premier.

---

# Exemple MoSCoW — Blog

| Fonctionnalité | Priorité |
|---|---|
| Consulter les articles | Must |
| Voir le détail d'un article | Must |
| Ajouter un article | Must |
| Modifier un article | Should |
| Supprimer un article | Should |
| Filtrer par catégorie | Could |
| Consulter les articles par rédacteur | Could |
| Ajouter des commentaires | Won't |

*Prior