
// Products data table
const products = [
    {
        id: 1,
        name: "Pure Argan Oil",
        category: "Face & Body Oil",
        price: 29.99,
        originalPrice: 39.99,
        image: "https://i.pinimg.com/1200x/f9/52/bd/f952bd0787b80c9d210221d0a19dea65.jpg",
        badge: "Bestseller",
        description: "100% organic, cold-pressed argan oil from Morocco. Perfect for skin, hair, and nails with anti-aging properties."
       
    },
    {
        id: 2,
        name: "Moroccan Black Soap",
        category: "Body Care",
        price: 19.99,
        originalPrice: 24.99,
        image: "https://i.pinimg.com/736x/e5/a3/a9/e5a3a964835d6c53f9537fdf96dafe32.jpg",
        badge: "",
        description: "Traditional Beldi soap made from olive oil and eucalyptus. Deeply cleanses and exfoliates for smooth, radiant skin."
       
    },
    {
        id: 3,
        name: "Ghassoul Clay Mask",
        category: "Face Care",
        price: 24.99,
        originalPrice: 29.99,
        image: "https://i.pinimg.com/1200x/7c/03/89/7c0389dadaf0241bd82936e6b5c5fb05.jpg",
        badge: "New",
        description: "Pure Moroccan rhassoul clay from the Atlas Mountains. Natural detox and purifying face mask for all skin types."
        
    },
    {
        id: 4,
        name: "Moroccan Rose Water",
        category: "Toner & Mist",
        price: 16.99,
        originalPrice: 21.99,
        image: "https://i.pinimg.com/1200x/ca/8c/3d/ca8c3d76e00f101461882b416c441abb.jpg",
        badge: "",
        description: "Pure rose water distilled from Damask roses in the Valley of Roses. Natural toner and refreshing mist."
        
    },
    {
        id: 5,
        name: "Prickly Pear Seed Oil",
        category: "Premium Oil",
        price: 89.99,
        originalPrice: 109.99,
        image: "https://i.pinimg.com/736x/b8/65/e1/b865e14a600e8dcdbeb159ca8baf14ed.jpg",
        badge: "Premium",
        description: "Rare and precious oil extracted from prickly pear cactus seeds. Rich in vitamin E and antioxidants for mature skin."
        
    },
    {
        id: 6,
        name: "Argan Hair Mask",
        category: "Hair Care",
        price: 34.99,
        originalPrice: 42.99,
        image: "https://i.pinimg.com/1200x/7e/4a/46/7e4a46f4100572403695b89dcb851146.jpg",
        badge: "",
        description: "Intensive hair treatment enriched with argan oil and natural herbs. Repairs damaged hair and adds shine."
    },
    {
        id: 7,
        name: "Saffron & Honey Face Cream",
        category: "Moisturizer",
        price: 45.99,
        originalPrice: 59.99,
        image: "https://i.pinimg.com/1200x/09/ac/07/09ac078fff908e170253a51e3205884a.jpg",
        badge: "Bestseller",
        description: "Luxurious face cream blending Moroccan saffron and wild honey for brightening and intense hydration."
       
    },
    {
        id: 8,
        name: "Amal Oil Blend",
        category: "Multi-Purpose Oil",
        price: 32.99,
        originalPrice: 39.99,
        image: "https://i.pinimg.com/736x/0e/2a/34/0e2a34c363db073b874240a87c69340d.jpg",
        badge: "",
        description: "Traditional Moroccan oil blend with argan, almond and olive oils for head-to-toe nourishment."
       
    },
    {
        id: 9,
        name: "Atlas Cedar Soap",
        category: "Body Care",
        price: 18.99,
        originalPrice: 22.99,
        image: "https://i.pinimg.com/736x/a5/94/e8/a594e8b9c99d730bc66f69db78afe1b1.jpg",
        badge: "Eco-Friendly",
        description: "Handmade soap with Atlas cedarwood essential oil for its antiseptic and aromatic properties."
    },
    {
        id: 10,
        name: "Gold & Argan Eye Serum",
        category: "Eye Care",
        price: 54.99,
        originalPrice: 69.99,
        image: "https://i.pinimg.com/736x/e5/40/a8/e540a888958cd35806eb967675aa969e.jpg",
        badge: "Premium",
        description: "Luxury eye treatment combining 24k gold flakes with pure argan oil to reduce dark circles and puffiness."
    },
    {
        id: 11,
        name: "Hammam Exfoliating Glove",
        category: "Bath Accessories",
        price: 12.99,
        originalPrice: 15.99,
        image: "https://i.pinimg.com/736x/e8/a2/6f/e8a26f4e2405822b55bc6152b5b11b38.jpg",
        badge: "",
        description: "Authentic Moroccan hammam glove for deep exfoliation and silky smooth skin."
    },
    {
        id: 12,
        name: "Orange Blossom Body Butter",
        category: "Body Moisturizer",
        price: 28.99,
        originalPrice: 34.99,
        image: "https://i.pinimg.com/474x/c5/94/d2/c594d2aaeecffae47ab03c16815d2d74.jpg",
        badge: "New",
        description: "Ultra-rich body butter infused with Moroccan orange blossom water for lasting hydration and delicate fragrance."
    }
];
// Generate product card HTML
function generateProductCard(product) {
    const badgeHtml = product.badge ? `<div class="badge ${product.badge.toLowerCase()}">${product.badge}</div>` : '';
    const originalPriceHtml = product.originalPrice ? `<span class="original-price">${product.originalPrice} DH</span>` : '';
    
    

    return `
        <div class="product-card" data-id="${product.id}">
            <div class="product-image">
                ${badgeHtml}
                <img src="${product.image}" alt="${product.name}" class="product-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="product-icon-fallback" style="display: none;">
                    <svg class="product-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>
            </div>
            <div class="product-category">${product.category}</div>
            <h3 class="product-title">${product.name}</h3>
            <p class="product-description">${product.description}</p>
            
            <div class="product-price-container">
                <div class="product-price">${product.price} DH</div>
                ${originalPriceHtml}
            </div>
            <button class="product-button" onclick="openPopup()">
                Buy Now
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 12l2 2 4-4"/>
                    <path d="M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z"/>
                </svg>
            </button>
        </div>
    `;
}


 // Display products
    function displayProducts() {
        const productsGrid = document.getElementById('products-grid');
        productsGrid.innerHTML = products.map(product => generateProductCard(product)).join('');
    }
    displayProducts();