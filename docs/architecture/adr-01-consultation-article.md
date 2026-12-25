# ADR-01 : Architecture MVC + Couche Service

- **Statut :** Accepté
- **Date :** 2026-12-22

## 1. Contexte

Dans le Sprint 1, l'objectif de l'US-01 est de permettre
au lecteur de consulter un article publié.

L'application doit récupérer l'article, vérifier son statut
et afficher son contenu.

Si le Contrôleur fait tout ce travail, il devient trop lourd
et difficile à maintenir.

Nous avons étudié deux solutions :
- Garder toute la logique dans le Contrôleur.
- Ajouter une couche Service.

Nous choisissons la deuxième solution pour séparer les rôles.
Une couche Repository n'est pas nécessaire pour ce sprint.

## 2. Décision

Nous choisissons l'architecture **MVC + Couche Service**.

Le Contrôleur reçoit la demande de l'utilisateur.
Il appelle le Service pour traiter les règles métier.
Ensuite, il retourne la Vue.

### Schéma d'architecture

```mermaid
flowchart LR
    U[Utilisateur] --> C[Contrôleur]
    C --> S[Couche Service]
    S --> M[Modèle]
    M --> DB[(Base de données)]
    C --> V[Vue]
```

### Rôle de chaque partie

- **Utilisateur :** demande à consulter un article.
- **Contrôleur :** reçoit la demande et appelle le Service.
- **Service :** applique les règles métier et prépare les données.
- **Modèle :** permet de récupérer les données des articles.
- **Base de données :** stocke les articles.
- **Vue :** affiche le contenu de l'article en HTML.

## 3. Conséquences

### Avantages

- Chaque partie a un rôle clair.
- Le Contrôleur reste léger.
- Le code est plus facile à comprendre.
- Les règles métier sont plus faciles à tester.
- Le projet est plus facile à maintenir.

### Limites

- Il faut créer un fichier Service en plus.
- Pour une fonction simple, cette architecture
  demande un peu plus de travail.
