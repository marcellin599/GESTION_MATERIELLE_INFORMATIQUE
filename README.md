# GESTION_MATERIELLE_INFORMATIQUE

## Description
Ce projet est une application web en **PHP/MySQL** pour la gestion des équipements informatiques.  
Il permet de :

- Ajouter un nouvel article (ordinateur, périphérique, etc.)
- Modifier les articles existants
- Afficher la liste des articles
- Sélectionner des détails selon le coût
- Interface utilisant **Bootstrap 5** pour un rendu responsive

---

## Technologies utilisées

- **PHP** pour la logique serveur
- **MySQL / MariaDB** pour la base de données
- **Bootstrap 5** pour le design et les modals
- **HTML / CSS** pour la mise en page

---

## Structure du projet
GESTION_MATERIELLE_INFORMATIQUE/
│
├─ index.php # Page principale / liste des articles
├─ update_data1.php # Script pour modifier un article
├─ insert_data.php # Script pour ajouter un article
├─ gestion1.php # Connexion à la base de données
├─ style1.css # Styles personnalisés
├─ im2.avif # Logo ou image
└─ README.md # Ce fichier
---

## Base de données

### Tables principales

#### `article`
| Champ        | Type       | Description                     |
|-------------|-----------|---------------------------------|
| id          | INT       | Identifiant unique               |
| marque      | VARCHAR   | Marque de l’équipement          |
| date        | DATE      | Date d’acquisition               |
| processeur  | VARCHAR   | Type de processeur               |
| ram         | VARCHAR   | Mémoire RAM                      |
| rom         | VARCHAR   | Stockage                          |
| taille      | VARCHAR   | Taille de l’écran ou appareil    |
| detail      | INT       | Référence vers la table `detail` |

#### `detail`
| Champ | Type   | Description                 |
|-------|-------|-----------------------------|
| id    | INT   | Identifiant unique           |
| prix  | DECIMAL | Coût ou prix associé à l’article |

> ⚠️ La base de données n’est pas incluse dans le dépôt. Il est recommandé de créer la base et les tables via un script SQL ou phpMyAdmin.

---
