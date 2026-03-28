<?php 
include '../Includes/Header.php'; 
?>
<link rel="stylesheet" href="../assets/Css/Shop.css">

<div class="bg-gray-50 py-10">
    <div class="container mx-auto px-6">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-12">
            <div>
                <h1 class="text-3xl font-black text-brand-dark uppercase tracking-tight">
                    Nos <span class="text-brand-orange">Boutiques</span> Partenaires
                </h1>
                <p class="text-gray-500 mt-2">Découvrez l'univers de nos vendeurs locaux certifiés.</p>
            </div>

            <div class="mt-6 md:mt-0 w-full md:w-1/3">
                <input type="text" id="shop-search" 
                       placeholder="Rechercher une boutique..." 
                       class="w-full px-5 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-brand-orange outline-none transition">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <?php
            // Simulation ou récupération réelle depuis la base de données
            // $query = $pdo->query("SELECT * FROM shops");
            
            // Pour l'exemple, voici une boucle simulée
            for ($i = 1; $i <= 6; $i++): 
            ?>
            <div class="shop-card-item">
                <a href="shop-detail.php?id=<?php echo $i; ?>" class="shop-card block">
                    <div class="shop-image-container">
                        <span class="status-badge bg-green-100 text-green-700">Ouvert</span>
                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=400" 
                             alt="Boutique" class="shop-image">
                    </div>
                    
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-2">
                            <h2 class="shop-name text-xl font-bold text-brand-dark">Boutique Artisanale <?php echo $i; ?></h2>
                            <span class="text-brand-orange text-sm font-semibold">4.8 ★</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">
                            Spécialiste de la décoration d'intérieur et d'accessoires faits main.
                        </p>
                        <div class="flex items-center text-xs text-gray-400 font-medium uppercase">
                            <svg class="w-4 h-4 mr-1 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Paris, France
                        </div>
                    </div>
                </a>
            </div>
            <?php endfor; ?>

        </div>
    </div>
</div>

<script src="../assets/Js/Shop.js"></script>
<script src="../assets/Js/Main.js"></script>

<?php include '../Includes/Footerr.php'; ?>