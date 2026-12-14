# Stack Technique — Blog des Lauréats

**Projet :** Blog des Lauréats  
**Établissement :** SoliCode Tanger  
**Référent pédagogique :** ESSARRAJ Fouad  

---

## 1. Présentation générale

La stack technique représente l'ensemble des technologies et des outils utilisés pour concevoir, développer, tester et maintenir le Blog des Lauréats.

Le projet comprend une application Web et une application mobile permettant aux utilisateurs de consulter les articles depuis différents appareils.

## 2. Technologies et leurs responsabilités

### A. Backend — Développement côté serveur

**PHP 8.3**

PHP est un langage de programmation côté serveur. Il permet de traiter les requêtes, d'exécuter la logique métier et de communiquer avec la base de données.

**Laravel 13**

Laravel est un framework PHP qui facilite le développement de l'application. Il permet de gérer les routes, les contrôleurs, les modèles, les formulaires et les interactions avec la base de données.

### B. Base de données

**MySQL 8**

MySQL est un système de gestion de base de données relationnelle. Il permet de stocker et d'organiser les utilisateurs, les articles, les catégories, les tags et les commentaires.

### C. Frontend — Interface Web

**Blade**

Blade est le moteur de templates de Laravel. Il permet de créer des pages HTML dynamiques.

**Tailwind CSS**

Tailwind CSS permet de créer des interfaces modernes et responsives grâce à des classes utilitaires.

**Preline UI**

Preline UI est une bibliothèque de composants basée sur Tailwind CSS. Elle fournit des éléments prêts à utiliser comme les boutons, les menus et les formulaires.

**Alpine.js**

Alpine.js est une bibliothèque JavaScript légère qui permet d'ajouter des interactions dynamiques aux pages.

### D. Application mobile

**NativePHP Mobile**

NativePHP Mobile est un outil qui permet de développer des applications mobiles en utilisant les technologies PHP et Laravel. Il permet d'intégrer une application Laravel dans une application mobile native.

**Kotlin**

Kotlin est un langage de programmation utilisé principalement pour le développement d'applications Android. Il permet de créer des fonctionnalités natives et d'interagir avec les capacités du téléphone.

**Android**

Android est un système d'exploitation mobile. Il constitue la plateforme cible pour l'exécution et l'utilisation de l'application mobile Blog des Lauréats.

### E. Sécurité et authentification

**Laravel Security & Laravel Sanctum**

Laravel fournit des mécanismes de sécurité pour protéger les données, gérer les sessions, authentifier les utilisateurs et contrôler les autorisations avec les Gates et les Policies.

Laravel Sanctum permet notamment de sécuriser l'authentification des API.

### F. Tests et qualité

**PHPUnit**

PHPUnit est un outil de tests automatisés pour PHP. Il permet de vérifier le fonctionnement des fonctionnalités et de détecter les erreurs.

### G. Gestion de versions

**Git**

Git permet de suivre les modifications du code, de conserver son historique et de faciliter le travail en équipe.

**GitHub**

GitHub est une plateforme qui permet d'héberger les dépôts Git, de partager le code et de collaborer sur le projet.

---

## 3. Synthèse de la stack technique

| Domaine | Technologie | Rôle principal |
|---|---|---|
| Backend | PHP 8.3 | Logique côté serveur |
| Framework | Laravel 13 | Structure de l'application |
| Base de données | MySQL 8 | Stockage des données |
| Templates | Blade | Pages Web dynamiques |
| CSS | Tailwind CSS | Mise en forme |
| UI | Preline UI | Composants d'interface |
| JavaScript | Alpine.js | Interactions dynamiques |
| Mobile | NativePHP Mobile | Développement mobile avec Laravel |
| Langage mobile | Kotlin | Développement Android natif |
| Plateforme mobile | Android | Exécution de l'application mobile |
| Sécurité | Laravel / Sanctum | Protection et authentification |
| Tests | PHPUnit | Vérification des fonctionnalités |
| Versioning | Git / GitHub | Gestion et partage du code |

## 4. Conclusion

Cette stack technique permet de développer le Blog des Lauréats sous forme d'une application Web et d'une application mobile.

PHP et Laravel assurent le fonctionnement côté serveur, MySQL gère les données, Blade et Tailwind CSS construisent l'interface Web.

NativePHP Mobile permet d'exploiter Laravel dans un environnement mobile, tandis que Kotlin permet de développer des fonctionnalités Android natives.

Enfin, les outils de sécurité, de test et de gestion de versions contribuent à garantir la qualité et la maintenabilité du projet.