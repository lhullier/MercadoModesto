<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mercado Modesto | Listagem de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="ml_style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-ml navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span style="color:#000;">🛒 Mercado</span> <span style="color:#000; font-weight:lighter;">Modesto</span>
            </a>
            <form class="d-flex w-50 mx-auto">
                <input class="form-control me-2" type="search" placeholder="Buscar produtos, marcas e muito mais..." aria-label="Search">
                <button class="btn btn-ml-primary" type="submit">Buscar</button>
            </form>
            <button class="btn btn-ml-yellow" id="logoutBtn" style="display:none;">Sair</button>
            <span id="welcomeMsg" class="ms-3" style="display:none;"></span>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="mb-4" style="font-size: 26px;">Produtos em Destaque</h1>
        
        <div id="loadingAlert" class="alert alert-info">Carregando produtos...</div>

        <div class="row row-cols-1 row-cols-md-4 g-4" id="productsList">
            </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // --- Lógica de Login/Logout ---
            const user = localStorage.getItem('userEmail');
            if (user) {
                $('#welcomeMsg').text(`Olá, ${user.split('@')[0]}!`).show();
                $('#logoutBtn').show().click(() => {
                    localStorage.removeItem('userEmail');
                    window.location.reload();
                });
            }

            // --- Fetch de Produtos da API ---
            fetch('https://dummyjson.com/products')
                .then(res => res.json())
                .then(data => {
                    $('#loadingAlert').hide();
                    const productsContainer = $('#productsList');
                    
                    data.products.slice(0, 2).forEach(product => {
                        const originalPrice = product.price;
                        const discountPercentage = product.discountPercentage;
                        const discountedPrice = originalPrice * (1 - discountPercentage / 100);
                        const ratingStars = '⭐'.repeat(Math.round(product.rating));

                        const cardHtml = `
                            <div class="col">
                                <div class="card h-100 ml-card">
                                    <img src="${product.thumbnail}" class="card-img-top product-card-img p-3" alt="${product.title}">
                                    <div class="card-body d-flex flex-column">
                                        <h4 class="ml-price-discounted">$${discountedPrice.toFixed(2)}</h4>
                                        <p class="mb-1">
                                            <span class="text-success me-2">-${Math.round(discountPercentage)}%</span>
                                            <del class="text-muted small">$${originalPrice.toFixed(2)}</del>
                                        </p>
                                        <p class="card-title mt-2" style="font-size: 16px;">${product.title}</p>
                                        <p class="card-text small text-muted">${ratingStars} (${product.rating})</p>
                                        <a href="product_detail.php?id=${product.id}" class="stretched-link"></a>
                                    </div>
                                </div>
                            </div>
                        `;
                        productsContainer.append(cardHtml);
                    });
                })
                .catch(error => {
                    $('#loadingAlert').removeClass('alert-info').addClass('alert-danger').text('Erro ao carregar produtos.');
                    console.error('Erro:', error);
                });
        });
    </script>
</body>
</html>