# 📦 Projet Laravel - Gestion CMU

Application web Laravel pour la gestion de la Couverture Maladie Universelle (CMU) avec plusieurs rôles (Admin, Président, Gérant, Vice-Président,Elves et Adherant). 

---

## ⚙️ Technologies utilisées

- Laravel
- Vite
- Bootstrap 5
- [Tabler UI](https://tabler.io/)
- MySQL
- SweetAlert2 (bibliothèque JavaScript populaire qui permet de créer des boîtes de dialogue modales)   
- GSAP est une bibliothèque JavaScript ultra-performante utilisée pour créer des animations fluides,    complexes et hautement personnalisables sur le web. Elle fonctionne parfaitement avec HTML, CSS, SVG et JavaScript.       

## 🚀 Fonctionnalités développées

- Authentification (login sécurisé)
- CRUD Admin, Président, Gérant, Vice-Président
- Recherche en temps réel (AJAX)
- Architecture MVC propre
- Gestion des rôles et permissions de base
- Connexion de tout les profil de la mutuelle exepter les adherants(voir default-dasbord.blade.php)
- Affichage des messages toast (notification)
- le page loader(animation de chargement de page)

🛠️ *À venir* :

- Tableau de bord  Admin
-creer carnet
-ajouter aherant

---

## 🛠️ Étapes pour installer le projet

### 1. Cloner le projet

git clone git@github.com:Ritchy1Flyer/gestion-cmu-poute.git
cd gestion-cmu-poute


### 2. Installer les dépendances PHP et Node

composer install
npm install

### 3. Copier et configurer le fichier .env

cp .env.example .env (sous lunix)

### 4. Dans le fichier .env, configure ta base de données 

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cmu_db
DB_USERNAME=root
DB_PASSWORD=

### 4. Générer la clé de l'application

php artisan key:generate

### 5. Lancer les migrations (et seed )

php artisan migrate
php artisan db:seed (si tu as un seeder)

### 6. Compiler les assets avec Vite
npm run dev
### 7. Démarrer le serveur Laravel
php artisan serve









