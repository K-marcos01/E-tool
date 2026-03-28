Structure du projet
/marketplace
│
├── /assets
│   ├── /css
│   │   └── style.css       (Animations personnalisées)
│   ├── /js
│   │   └── main.js        (Interactivité client)
│   └── /img               (Logo et bannières)
│
├── /config
│   └── db.php             (Connexion PDO à MySQL)
│
├── /includes
│   ├── header.php         (Navbar commune)
│   └── footer.php         (Pied de page commun)
│
├── /admin
│   └── dashboard.php      (Gestion de toutes les boutiques)
│
├── /boutique
│   ├── dashboard.php      (Gestion des stocks/produits)
│   └── ajouter-produit.php
│
├── index.php              (Interface Clientèle - Accueil)
├── boutiques.php          (Liste des boutiques)
├── login.php              (Connexion)
└── register.php           (Inscription)