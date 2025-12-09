<?php
$productId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$productTitle = isset($_GET['title']) ? $_GET['title'] : 'Produto Desconhecido';

if (!$productId) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Mercado Modesto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="ml_style.css" rel="stylesheet">
    <style>
        .payment-info-container { background-color: var(--ml-gray-light); padding: 15px; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="container-fluid ml-top-bar mb-4">
        <div class="container">
             <a class="navbar-brand" href="index.php">
                <span style="color:#000;">🛒 Mercado</span> <span style="color:#000; font-weight:lighter;">Modesto</span>
            </a>
        </div>
    </div>

    <div class="container">
        <h1 class="mb-4">Finalizar Compra</h1>
        <div class="row">
            <div class="col-md-4 order-md-2 mb-4">
                <div class="checkout-box">
                    <h4 class="mb-3">Resumo da Compra</h4>
                    <ul class="list-group mb-3">
                        <li class="list-group-item d-flex justify-content-between lh-sm">
                            <div>
                                <h6 class="my-0">Produto:</h6>
                                <small class="text-muted" id="productCheckoutTitle"><?php echo htmlspecialchars($productTitle); ?></small>
                            </div>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Localização (Frete):</span>
                            <strong id="geolocationCoords">...</strong>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-md-8 order-md-1">
                <div class="checkout-box">
                    <h4 class="mb-3">Informações de Pagamento e Segurança</h4>
                    
                    <div id="cameraCaptureAlert" class="alert alert-warning">
                        <p class="mb-1"><strong>Segurança:</strong> Permita a câmera para a verificação facial.</p>
                        <video id="videoElement" autoplay muted style="width: 100%; height: auto; display: none;"></video>
                        <canvas id="canvasElement" style="display: none;"></canvas>
                        <button class="btn btn-ml-yellow btn-sm mt-2" id="startCameraBtn">Habilitar Câmera</button>
                        <span id="cameraStatus" class="ms-3 text-success" style="display:none;">Câmera OK!</span>
                    </div>

                    <div class="payment-info-container mt-3">
                        <ul class="nav nav-tabs" id="paymentTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="cc-tab" data-bs-toggle="tab" data-bs-target="#cc" type="button" role="tab">Cartão de Crédito</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pix-tab" data-bs-toggle="tab" data-bs-target="#pix" type="button" role="tab">Pix</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="paymentTabContent">
                            <div class="tab-pane fade show active p-3" id="cc" role="tabpanel">
                                <form id="ccForm">
                                    <div class="row g-3">
                                        <div class="col-md-6"><label for="ccName" class="form-label">Nome no Cartão</label><input type="text" class="form-control" id="ccName" required></div>
                                        <div class="col-md-6"><label for="ccNumber" class="form-label">Número do Cartão</label><input type="text" class="form-control" id="ccNumber" placeholder="Ex: 4000 0000 0000 0000" required><div class="invalid-feedback">Número de cartão inválido.</div></div>
                                        <div class="col-md-3"><label for="ccExpirationMonth" class="form-label">Mês</label><input type="text" class="form-control" id="ccExpirationMonth" placeholder="MM" maxlength="2" required></div>
                                        <div class="col-md-3"><label for="ccExpirationYear" class="form-label">Ano</label><input type="text" class="form-control" id="ccExpirationYear" placeholder="AAAA" maxlength="4" required></div>
                                        <div class="col-md-3"><label for="ccCvv" class="form-label">CVV</label><input type="text" class="form-control" id="ccCvv" maxlength="4" required></div>
                                    </div>
                                    <hr class="my-4">
                                    <button class="w-100 btn btn-ml-primary btn-lg" type="submit" id="confirmCcBtn" disabled>Confirmar Compra</button>
                                </form>
                            </div>

                            <div class="tab-pane fade p-3" id="pix" role="tabpanel">
                                <div class="alert alert-info text-center">
                                    <h5 class="mt-2">Chave Pix para Pagamento:</h5>
                                    <p class="display-6" id="pixKey"></p>
                                    <p class="mb-0"><strong>Simulação:</strong> Redirecionando em <span id="pixTimer" class="fw-bold">10</span> segundos.</p>
                                    <button class="btn btn-ml-yellow mt-3" id="startPixBtn">Gerar Chave Pix</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const productId = <?php echo $productId; ?>;
        const productTitle = "<?php echo htmlspecialchars($productTitle); ?>";
        let isCameraApproved = false;
        
        // --- 1. Verifica Login ---
        if (!localStorage.getItem('userEmail')) {
            const currentUrl = encodeURIComponent(window.location.href);
            window.location.href = `login.php?redirect=${currentUrl}`;
        }
        
        function redirectToSuccess(paymentMethod) {
             window.location.href = `success.php?id=${productId}&title=${encodeURIComponent(productTitle)}&payment=${paymentMethod}`;
        }

        $(document).ready(function() {
            // --- 2. Geolocalização ---
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(position => {
                    const lat = position.coords.latitude.toFixed(4);
                    const lon = position.coords.longitude.toFixed(4);
                    $('#geolocationCoords').text(`Lat: ${lat}, Lon: ${lon}`);
                }, error => {
                    $('#geolocationCoords').text('Não autorizado.');
                });
            } else {
                $('#geolocationCoords').text('Geolocalização não suportada.');
            }

            // --- 3. Captura de Câmera ---
            const video = document.getElementById('videoElement');
            const startCameraBtn = $('#startCameraBtn');
            
            startCameraBtn.click(function() {
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    navigator.mediaDevices.getUserMedia({ video: true })
                        .then(function(stream) {
                            video.srcObject = stream;
                            video.style.display = 'block';
                            startCameraBtn.hide();
                            $('#cameraStatus').show();
                            isCameraApproved = true;
                            $('#ccNumber').trigger('input'); // Revalida
                        })
                        .catch(function(error) {
                            $('#cameraCaptureAlert').removeClass('alert-warning').addClass('alert-danger').html('Acesso à câmera negado.');
                            isCameraApproved = false;
                        });
                } else {
                    $('#cameraCaptureAlert').removeClass('alert-warning').addClass('alert-danger').html('Captura de vídeo não suportada.');
                    isCameraApproved = false;
                }
            });


            // --- 4. Validação do Cartão de Crédito ---
            const ccNumberInput = $('#ccNumber');
            const confirmCcBtn = $('#confirmCcBtn');

            function validateCreditCard(value) {
                value = value.replace(/\D/g, ''); 
                if (value.length < 13 || value.length > 19) { return false; }

                let sum = 0;
                let double = false;
                for (let i = value.length - 1; i >= 0; i--) {
                    let digit = parseInt(value.charAt(i), 10);
                    if (double) { digit *= 2; if (digit > 9) { digit -= 9; } }
                    sum += digit;
                    double = !double;
                }
                return sum % 10 === 0;
            }

            ccNumberInput.on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                let formattedValue = value.match(/.{1,4}/g)?.join(' ') || '';
                $(this).val(formattedValue);

                const isValid = validateCreditCard(value);

                if (isValid) {
                    ccNumberInput.removeClass('is-invalid').addClass('is-valid');
                    confirmCcBtn.prop('disabled', !isCameraApproved); 
                } else {
                    ccNumberInput.removeClass('is-valid');
                    if (value.length >= 13) {
                       ccNumberInput.addClass('is-invalid');
                    } else {
                       ccNumberInput.removeClass('is-invalid');
                    }
                    confirmCcBtn.prop('disabled', true);
                }
            }).trigger('input');

            $('#ccForm').submit(function(e) {
                e.preventDefault();
                if (confirmCcBtn.prop('disabled') === false) {
                    redirectToSuccess('Cartão de Crédito');
                }
            });


            // --- 5. Pagamento via Pix ---
            $('#startPixBtn').click(function() {
                const randomKey = Array.from({length: 32}, () => '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'[Math.floor(Math.random() * 62)]).join('');
                $('#pixKey').text(randomKey);
                $('#startPixBtn').prop('disabled', true).text('Aguardando Pagamento...');

                let timer = 10;
                $('#pixTimer').text(timer);
                
                const interval = setInterval(() => {
                    timer--;
                    $('#pixTimer').text(timer);

                    if (timer <= 0) {
                        clearInterval(interval);
                        redirectToSuccess('Pix');
                    }
                }, 1000);
            });
        });
    </script>
</body>
</html>