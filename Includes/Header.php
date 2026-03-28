<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-tool</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="../assets/Css/Style.css">
</head>
<body class="flex flex-col min-h-screen">

   <div id="sidebar-overlay"></div>

<aside id="sidebar" class="text-white p-6">
    <div class="flex justify-between items-center mb-10">
        <span class="text-xl font-bold"><span class="text-brand-orange">●</span> Menu</span>
        <button id="close-sidebar" class="text-2xl">&times;</button>
    </div>
    
    <nav class="flex flex-col space-y-6 text-lg">
        <a href="index.php" class="text-brand-orange font-semibold">Accueil</a>
        <a href="Shop.php" class="hover:text-brand-orange transition">Toutes les Boutiques</a>
        <a href="#" class="hover:text-brand-orange transition">Catégories</a>
        <a href="#" class="hover:text-brand-orange transition">Promotions</a>
        <a href="login.php" class="hover:text-brand-orange transition">Se connecter</a>
        <hr class="border-gray-700">
        <a href="login.php" class="text-sm">Mon Compte</a>
        <a href="register.php" class="text-sm">Devenir Vendeur</a>
    </nav>
</aside>

<nav class="nav-sticky text-white p-4 sticky top-0 z-50 shadow-md">
    <div class="container mx-auto flex justify-between items-center">
        
        <button id="burger-menu" class="md:hidden flex flex-col focus:outline-none">
            <div class="burger-line"></div>
            <div class="burger-line"></div>
            <div class="burger-line"></div>
        </button>

        <a href="index.php" class="text-2xl font-bold flex items-center">
            <span class="logo-dot">E-</span>tool
        </a>

        <div class="hidden md:flex space-x-8">
            <a href="index.php" class="nav-link text-brand-orange">Accueil</a>
            <a href="Shop.php" class="nav-link">Boutiques</a>
            <a href="#" class="nav-link">Catégories</a>
            <a href="#" class="nav-link">Contact</a>
        </div>

        <div class="hidden md:block">
            <a href="login.php" class="bg-brand-orange px-6 py-2 rounded-md font-bold hover-scale inline-block text-white shadow-lg">
                Se connecter
            </a>
        </div>
    </div>
</nav>
    <main class="flex-grow"></main>
    <script src="../assets/Js/Main.js"></script>