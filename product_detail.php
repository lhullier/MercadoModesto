<?php
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 1;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Produto | Mercado Modesto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="ml_style.css" rel="stylesheet">
    <style>
        .main-img { max-height: 450px; object-fit: contain; padding: 10px; }
        .gallery-img { cursor: pointer; border: 2px solid transparent; height: 80px; object-fit: cover; }
        .gallery-img.active { border-color: var(--ml-blue); }
        .product-main-info { background-color: #fff; padding: 20px; border-radius: 6px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-ml navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span style="color:#000;">🛒 Mercado</span> <span style="color:#000; font-weight:lighter;">Modesto</span>
            </a>
            <form class="d-flex w-50 mx-auto">
                <input class="form-control me-2" type="search" placeholder="Buscar..." aria-label="Search">
                <button class="btn btn-ml-primary" type="submit">Buscar</button>
            </form>
        </div>
    </nav>
    <div class="container mt-4">
        <div id="productDetail" class="row">
            <div id="loadingAlert" class="alert alert-info">Carregando detalhes do produto...</div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const productId = <?php echo $productId; ?>;
        let productTitle = '';

        $(document).ready(function() {
            // --- Fetch do Detalhe do Produto ---
            fetch(`https://dummyjson.com/products/${productId}`)
                .then(res => res.json())
                .then(product => {
                    $('#loadingAlert').hide();
                    productTitle = product.title;
                    
                    const originalPrice = product.price;
                    const discountPercentage = product.discountPercentage;
                    const discountedPrice = originalPrice * (1 - discountPercentage / 100);
                    const ratingStars = '⭐'.repeat(Math.round(product.rating));

                    const galleryHtml = product.images.map((img, index) => `
                        <div class="col-3 p-1">
                            <img src="${img}" class="img-fluid gallery-img ${index === 0 ? 'active' : ''}" alt="Miniatura ${index + 1}">
                        </div>
                    `).join('');

                    const detailHtml = `
                        <div class="col-md-5 mb-4">
                            <div class="product-info-box">
                                <img src="${product.thumbnail}" class="img-fluid rounded main-img" id="mainImage" alt="${product.title}">
                                <div class="row mt-2" id="galleryContainer">
                                    ${galleryHtml}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="product-main-info mb-4">
                                <p class="text-muted small">Código: <strong>${product.id}</strong></p>
                                <h1 class="mb-3" style="font-size: 24px;">${product.title}</h1>
                                <p>
                                    ${ratingStars} (${product.rating} de 5.0) | <span class="text-success fw-bold">${product.stock > 0 ? 'Em estoque' : 'Sem estoque'}</span>
                                </p>
                                <hr>
                                <h4>Descrição</h4>
                                <p class="text-muted">${product.description}</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="product-info-box p-3">
                                <p class="mb-1 text-danger small fw-bold">Chegou com ${Math.round(discountPercentage)}% OFF!</p>
                                <div class="d-flex align-items-end mb-2">
                                    <h2 class="ml-price-discounted">$${discountedPrice.toFixed(2)}</h2>
                                    <del class="text-muted ms-2 small">$${originalPrice.toFixed(2)}</del>
                                </div>
                                <hr>
                                
                                <p class="text-success fw-bold">Frete Grátis</p>
                                
                                <button id="buyButton" class="btn btn-ml-primary btn-lg w-100 mt-3">Comprar Agora</button>
                                <button class="btn btn-ml-yellow btn-lg w-100 mt-2">Adicionar ao Carrinho</button>
                            </div>
                        </div>
                    `;
                    $('#productDetail').html(detailHtml);

                    // --- Lógica da Galeria ---
                    $('#galleryContainer').on('click', '.gallery-img', function() {
                        $('.gallery-img').removeClass('active');
                        $(this).addClass('active');
                        $('#mainImage').attr('src', $(this).attr('src'));
                    });

                    // --- Lógica do Botão de Compra ---
                    $('#buyButton').click(function() {
                        const isLogged = localStorage.getItem('userEmail');
                        const redirectUrl = `checkout.php?id=${productId}&title=${encodeURIComponent(productTitle)}`;
                        
                        if (isLogged) {
                            window.location.href = redirectUrl;
                        } else {
                            window.location.href = `login.php?redirect=${encodeURIComponent(redirectUrl)}`;
                        }
                    });
                })
                .catch(error => {
                    $('#loadingAlert').removeClass('alert-info').addClass('alert-danger').text('Erro ao carregar detalhes do produto.');
                    console.error('Erro:', error);
                });
        });
    </script>
</body>
</html>