🖥️ TechMatch - Plateforme d'Aide au Choix PC

Plateforme web complète pour aider les utilisateurs à trouver ou construire leur PC idéal. Deux modes adaptés à chaque niveau : un comparateur simple pour les novices et un configurateur avancé pour les experts.

![Laravel](https://img.shields.io/badge/Laravel-12-red?logo=laravel)
![Vue.js](https://img.shields.io/badge/Vue.js-3-green?logo=vue.js)
![TailwindCSS](https://img.shields.io/badge/Tailwind-CSS-blue?logo=tailwindcss)

## 🎯 Concept

| Mode Novice | Mode Expert |
|-------------|-------------|
| Pour les débutants | Pour les passionnés |
| Recherche de PC complets | Configuration sur-mesure |
| Comparaison simple | Graphe interactif |
| Choix guidé | Contrôle total |

## ✨ Fonctionnalités

### 👶 Mode Novice - Comparateur PC
- 🔍 Recherche de PC complets selon vos besoins
- ⚖️ Comparaison côte à côte entre plusieurs PC
- 🏷️ Filtres par usage (gaming, bureautique, création)
- 💰 Tri par prix et rapport qualité/prix
- 📋 Fiches détaillées simplifiées

### 🧑‍💻 Mode Expert - Configurateur visuel
- 🔗 Interface de configuration par graphe interactif (Vue Flow)
- 🔌 Visualisation des connexions entre composants (carte mère, CPU, GPU, RAM, stockage)
- 📊 Système de tri par score de performance avec badges visuels
- ⚡ Vérification de compatibilité en temps réel (socket CPU, chipset, type de RAM)
- 💰 Calcul automatique du prix total TTC/HT

### 📄 Génération de devis PDF
- Export PDF professionnel avec récapitulatif
- 📈 Affichage des scores de performance
- 🧾 Calcul automatique de la TVA (20%)
- 🎨 Design moderne avec barre de performance globale

### 🗄️ Base de données
- 43+ composants PC (processeurs, cartes graphiques, RAM, stockage, alimentations, boîtiers)
- 📋 Spécifications techniques détaillées
- 🖼️ Images des produits

## 🛠️ Stack Technique

| Technologie | Version | Usage |
|-------------|---------|-------|
| Laravel | 12 | Backend API & Controllers |
| Vue.js | 3 | Frontend réactif |
| Inertia.js | 2 | SPA sans API |
| Tailwind CSS | 4 | Styling |
| Vue Flow | - | Graphe interactif (Mode Expert) |
| DomPDF | 3 | Génération PDF |
| SQLite/MySQL | - | Base de données |

## 🚀 Installation
```bash
# Cloner le projet
git clone https://github.com/djionne16/techmatch.git
cd techmatch

# Installer les dépendances
composer install
npm install

# Configuration
cp .env.example .env
php artisan key:generate

# Base de données
php artisan migrate
php artisan db:seed --class=ComponentSeeder

# Lancer le projet
php artisan serve
npm run dev
```

## 📸 Captures d'écran

*À venir*

## 📝 Licence

Ce projet est sous licence MIT.

## 👤 Auteur

- GitHub: [@djionne16](https://github.com/djionne16)
