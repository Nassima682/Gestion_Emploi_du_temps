# Gestion d'Emploi du Temps - Pôle Digital et IA | CMC RSK

Cette application est une solution centralisée pour la gestion des emplois du temps du Pôle Digital et Intelligence Artificielle. Elle permet aux stagiaires de consulter les plannings, aux formateurs de voir leur emploi du temps personnel, et aux administrateurs de gérer les séances avec un système anti-conflit.

## 🚀 Fonctionnalités

- **Espace Public (Stagiaires)** : Recherche dynamique par filière et groupe.
- **Espace Administrateur** : 
    - Tableau de bord statistique.
    - Planification de séances avec détection de conflits (Formateur, Salle, Groupe).
    - Design haute visibilité.
- **Espace Formateur** : 
    - Consultation du planning personnel.
    - Recherche de plannings de groupes.
- **Exportation** : Export des emplois du temps au format PDF.

## 🛠️ Installation

Suivez ces étapes pour installer le projet localement :

1. **Cloner le projet** :
   ```bash
   git clone https://github.com/Nassima682/Gestion_Emploi_du_temps.git
   cd Gestion_Emploi_du_temps
   ```

2. **Installer les dépendances PHP** :
   ```bash
   composer install
   ```

3. **Installer les dépendances JS** :
   ```bash
   npm install
   npm run build
   ```

4. **Configuration de l'environnement** :
   - Copiez le fichier `.env.example` vers `.env` :
     ```bash
     cp .env.example .env
     ```
   - Configurez votre base de données dans le fichier `.env`.
   - Générez la clé de l'application :
     ```bash
     php artisan key:generate
     ```

5. **Migrations et Seeders** (Inclus dans le dépôt) :
   Cette étape crée les tables et remplit la base de données avec des données de test (Filières, Groupes, Formateurs, Salles, Séances).
   ```bash
   php artisan migrate:refresh --seed
   ```

6. **Lancer le serveur** :
   ```bash
   php artisan serve
   ```

## 🔐 Comptes de Test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| **Administrateur** | `admin@gmail.com` | `password` |
| **Formateur** | `imane.fritet@ofppt.ma` | `password` |

## 📂 Structure du projet (Inclus)
- **Migrations** : Toutes les tables nécessaires sont dans `database/migrations`.
- **Seeders** : Le jeu de données complet est dans `database/seeders`.
- **Controllers** : Logique métier dans `app/Http/Controllers/`.
- **Vues** : Designs personnalisés dans `resources/views/`.

---
Développé dans le cadre du projet CMC RSK.
