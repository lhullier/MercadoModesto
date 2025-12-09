<?php
// PHP para capturar os dados do produto e o método de pagamento
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0; // Use 0 ou 'N/A'
$productTitle = isset($_GET['title']) ? $_GET['title'] : 'Produto Desconhecido';
$paymentMethod = isset($_GET['payment']) ? $_GET['payment'] : 'Não Informado';

<?php
// 1. Captura de Parâmetros
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$productTitle = isset($_GET['title']) ? $_GET['title'] : 'Produto Desconhecido';
$paymentMethod = isset($_GET['payment']) ? $_GET['payment'] : 'Não Informado';


// 2. Simulação: Mapeamento de Dados Fictícios por ID (Chaves são inteiros)
$basePrices = [
    1 => ['price' => 1299.99, 'discount' => 150.00, 'shipping' => 5],
    2 => ['price' => 899.50, 'discount' => 89.95, 'shipping' => 7],
    3 => ['price' => 600.00, 'discount' => 90.00, 'shipping' => 4],
    4 => ['price' => 50.00, 'discount' => 5.00, 'shipping' => 6],
    5 => ['price' => 150.00, 'discount' => 20.00, 'shipping' => 5],
    6 => ['price' => 99.90, 'discount' => 9.99, 'shipping' => 8], // <-- ID 6 Mapeado
    7 => ['price' => 300.00, 'discount' => 30.00, 'shipping' => 3],
    8 => ['price' => 200.00, 'discount' => 15.00, 'shipping' => 5],
    9 => ['price' => 750.00, 'discount' => 75.00, 'shipping' => 7],
    10 => ['price' => 1000.00, 'discount' => 100.00, 'shipping' => 4],
];

// 3. Fallback/Padrão
$defaultData = [
    'price' => 450.00,       // Preço Padrão
    'discount' => 50.00,     // Desconto Padrão
    'shipping' => 5          // Frete Padrão
];

// 4. Recupera dados:
// Tenta usar o ID como chave. Se falhar, usa os dados padrão.
$productData = $basePrices[$productId] ?? $defaultData;


$price = $productData['price']; 
$discount = $productData['discount']; 
$shippingDays = $productData['shipping'];

// Cálculo Final
$finalPrice = $price - $discount;
$shippingInfo = "Previsão de entrega em $shippingDays dias úteis após a postagem.";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra Aprovada! | Mercado Modesto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" media="screen">
    <link href="ml_style.css" rel="stylesheet" media="screen">
    
    <style media="print">
        body { 
            font-family: 'Arial', sans-serif; 
            background: #fff !important;
        }
        .no-print { 
            display: none !important; 
        }
        .print-container { 
            padding: 20px; 
            border: 1px solid #ccc;
            box-shadow: none;
        }
        h1 { 
            color: #007bff !important;
        }
        .table th, .table td {
            border: 1px solid #ddd !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid ml-top-bar mb-4 no-print">
        <div class="container">
             <a class="navbar-brand" href="index.php">
                <span style="color:#000;">🛒 Mercado</span> <span style="color:#000; font-weight:lighter;">Modesto</span>
            </a>
        </div>
    </div>
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 checkout-box print-container">
                
                <h1 class="mb-4" style="color: var(--ml-blue);"><i class="bi bi-check-circle-fill"></i> 🎉 Compra Aprovada!</h1>
                <p class="lead">Seu pedido foi processado com sucesso.</p>
                <hr>

                <h3 class="mb-3">Detalhes do Pedido</h3>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Código do Produto</th>
                                <td><?php echo htmlspecialchars($productId); ?></td>
                            </tr>
                            <tr>
                                <th>Título do Produto</th>
                                <td><?php echo htmlspecialchars($productTitle); ?></td>
                            </tr>
                            <tr>
                                <th>Preço Original (Simulado)</th>
                                <td>$<?php echo number_format($price, 2, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <th>Desconto (Simulado)</th>
                                <td class="text-danger">-$<?php echo number_format($discount, 2, ',', '.'); ?></td>
                            </tr>
                            <tr class="table-success">
                                <th><strong>Preço Total Final</strong></th>
                                <td><strong>$<?php echo number_format($finalPrice, 2, ',', '.'); ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <h4 class="mt-4">Frete e Entrega</h4>
                <div class="alert alert-info">
                    <p class="mb-1"><strong>Prazo Estimado:</strong> <?php echo htmlspecialchars($shippingInfo); ?></p>
                    <p class="mb-0 small text-muted">Método de Pagamento: <?php echo htmlspecialchars($paymentMethod); ?></p>
                </div>
                
                <div class="no-print mt-4 d-flex justify-content-between">
                    <a href="index.php" class="btn btn-ml-primary">Voltar à Listagem</a>
                    <button id="printBtn" class="btn btn-ml-yellow">Imprimir Relatório</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#printBtn').click(function() {
                window.print();
            });
        });
    </script>
</body>
</html>