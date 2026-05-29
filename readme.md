## 📌 1. Installation de l'Infrastructure et Déploiement Local

Pour initialiser l'environnement de développement local, une pile AMP standardisée est requise (XAMPP ou WAMP sous PHP &ge; 7.4).

### Étape 1.1 : Migration des fichiers sources
Déplacez l'intégralité du répertoire de l'application dans le répertoire racine public de votre serveur :
* **XAMPP :** `C:\xampp\htdocs\Projet site ecommerce\`
* **WAMP :** `C:\wamp64\www\Projet site ecommerce\`

### Étape 1.2 : Exécution du Script d'Initialisation de la Base de Données
1. Lancez l'interface de contrôle WAMP/XAMPP et démarrez les modules **Apache** et **MySQL**.
2. Ouvrez votre navigateur et accédez à l'URL d'administration : `http://localhost/phpmyadmin/`.
3. Cliquez sur l'onglet **SQL** dans la barre de navigation supérieure.
4. Copiez-collez l'intégralité du script de structure situé dans **schema.sql**, puis cliquez sur **Exécuter**. Cette opération crée la base `webshop_db`, instancie les contraintes relationnelles, et injecte les articles de démonstration.