# 📦 Projet Laravel - Gestion CMU

Application web Laravel pour la gestion de la Couverture Maladie Universelle (CMU) avec plusieurs rôles (Admin, Président, Gérant, Vice-Président,Elves et Adherant). 

---

## ⚙️ Technologies utilisées

- Laravel
- Vite
- Bootstrap 5
- [Tabler UI](https://tabler.io/)
- MySQL
- SweetAlert2: est une bibliothèque JavaScript populaire qui permet de créer des boîtes de dialogue modales          attrayantes et personnalisables. Voici un aperçu de ce que cette bibliothèque peut faire :

1. **Alertes et Notifications** :
   - **Alertes de base** : Afficher des messages d'alerte simples avec un titre, du texte et une icône.
   - **Notifications** : Afficher des notifications temporaires qui disparaissent après un certain temps.

2. **Boîtes de dialogue de confirmation** :
   - **Confirmations** : Poser des questions aux utilisateurs avec des boutons pour confirmer ou annuler une action.
   - **Entrées utilisateur** : Permettre aux utilisateurs de saisir du texte ou de sélectionner des options dans une boîte de dialogue.

3. **Personnalisation** :
   - **Icônes** : Utiliser différentes icônes pour les messages (succès, erreur, avertissement, information, question).
   - **Styles** : Personnaliser les couleurs, les polices et les styles des boîtes de dialogue.
   - **Animations** : Ajouter des animations pour rendre les boîtes de dialogue plus attrayantes.

4. **Fonctionnalités avancées** :
   - **Promesses** : Utiliser des promesses pour gérer les résultats des boîtes de dialogue de manière asynchrone.
   - **Chargement** : Afficher des indicateurs de chargement pendant les opérations asynchrones.
   - **HTML personnalisé** : Inclure du HTML personnalisé dans les boîtes de dialogue pour des contenus riches.



## 🚀 Fonctionnalités développées

- Authentification (login sécurisé)
- CRUD Admin, Président, Gérant, Vice-Président
- Recherche en temps réel (AJAX)
- Architecture MVC propre
- Gestion des rôles et permissions de base
- Connexion de tout les profil de la mutuelle exepter les adherants(voir default-dasbord.blade.php)

🛠️ *À venir* :
- Affichage des messages toast (notification)
- Tableau de bord  Admin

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









