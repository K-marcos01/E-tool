<?php include '../Includes/Header.php'; 
?>

<header class="relative h-[80vh] flex items-center bg-black overflow-hidden">
    <img src="../Img/Index.jpeg"
         class="absolute inset-0 w-full h-full object-cover opacity-65" 
         alt="Bannière Marché">
         

    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-3xl">
            <span class="inline-block bg-brand-orange text-white text-xs font-bold px-4 py-1 rounded-full mb-6 uppercase tracking-widest">
                The World's Best Marketplace
            </span>
            
            <h1 class="text-5xl md:text-7xl font-extrabold text-white leading-tight mb-6">
                Discover <span class="text-brand-orange">Unique</span> <br> Goods from Local Sellers
            </h1>
            
            <p class="text-xl text-gray-200 mb-10 max-w-xl">
                Trouvez des trésors artisanaux et soutenez les créateurs locaux à travers notre plateforme sécurisée.
            </p>
            
            <div class="flex flex-wrap gap-4">
                <a href="Shop.php" style="text-decoration: none;">
                <button class="btn-shop bg-brand-orange text-white px-10 py-4 rounded-md font-bold text-lg hover-effect shadow-lg">
                    Shop Now →
                </button>
                </a>
                <button class="bg-white text-brand-dark px-10 py-4 rounded-md font-bold text-lg hover:bg-gray-100 transition duration-300">
                    Learn More
                </button>
            </div>
        </div>
    </div>
</header>

<section class="bg-white py-12 border-b">
    <div class="container mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        <div class="animate-pulse">
            <h3 class="text-4xl font-black text-brand-dark">12K+</h3>
            <p class="text-gray-500 font-medium uppercase text-xs mt-2">Produits listés</p>
        </div>
        <div class="animate-pulse">
            <h3 class="text-4xl font-black text-brand-dark">3.4K+</h3>
            <p class="text-gray-500 font-medium uppercase text-xs mt-2">Vendeurs actifs</p>
        </div>
        <div class="animate-pulse">
            <h3 class="text-4xl font-black text-brand-dark">98%</h3>
            <p class="text-gray-500 font-medium uppercase text-xs mt-2">Clients satisfaits</p>
        </div>
        <div class="animate-pulse">
            <h3 class="text-4xl font-black text-brand-dark">50+</h3>
            <p class="text-gray-500 font-medium uppercase text-xs mt-2">Catégories</p>
        </div>
    </div>
</section>


<script src="../assets/Js/Main.js"></script>

<?php 
// Inclusion du Footer (Pied de page)
include '../Includes/Footerr.php'; 
?>