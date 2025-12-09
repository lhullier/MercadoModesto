Documentação do Projeto: Mercado Modesto
=========================================

Este documento detalha a estrutura, tecnologias utilizadas e as funcionalidades implementadas no projeto "Mercado Modesto", um clone simplificado do front-end de uma plataforma de e-commerce, desenvolvido com ênfase em Bootstrap, PHP (como esqueleto) e JavaScript/jQuery (para a dinâmica).
Foram desconsiderados aspectos de segurança necessários a um projeto real, como proteção contra XSS, CSRF, Injection, backend seguro para PIX e cartão com API própria de pagamentos.

1. Tecnologias Utilizadas

- PHP	Estrutura básica das páginas (.php) e manipulação inicial de parâmetros de URL.
- Bootstrap 5.3	Framework CSS para o design responsivo, componentes (Navbar, Cards, Formulários, Tabs) e estilização geral.
- HTML5/CSS3	Marcação estrutural e customização de estilos.
- JavaScript (ES6+)	Lógica de autenticação, geolocalização, validação de formulários e captura de vídeo.
- jQuery 3.7	Facilita a manipulação do DOM e requisições assíncronas (AJAX/Fetch API).
- Fetch API	Utilizada para buscar dados dos produtos da API externa.
- LocalStorage	Simulação do estado de "usuário logado" e armazenamento de dados de autenticação.
- DummyJSON	API externa (https://dummyjson.com/products) para fornecer dados simulados de produtos.


2. Estrutura de Arquivos
O projeto é composto pelos seguintes arquivos principais:
    • index.php: Página principal, listagem de produtos.
    • product_detail.php: Página de detalhes de um único produto.
    • login.php: Página para autenticação de usuário.
    • checkout.php: Formulário de pagamento (Cartão ou Pix).
    • success.php: Página de confirmação de compra aprovada.

3. Funcionalidades Detalhadas

3.1. Listagem de Produtos (index.php)
    • Fonte de Dados: Utiliza a Fetch API (ou jQuery $.ajax) para consumir o endpoint https://dummyjson.com/products.
    • Exibição: Apresenta os 2 produtos em cards do Bootstrap (row row-cols-md-3).
    • Informações por Card: Título, foto, preço original, preço com desconto (calculado via JS) e avaliação.

3.2. Detalhes do Produto (product_detail.php)
    • Parâmetros de URL: O ID do produto é capturado via $_GET['id'] no PHP e lido pelo JavaScript para buscar o item específico (ex: https://dummyjson.com/products/1).
    • Galeria: Implementação dinâmica de miniaturas de imagens que alteram a imagem principal ao serem clicadas.
    • Botão de Compra: Inicia o fluxo de checkout e verifica o status de login.

3.3. Fluxo de Autenticação (Login & Redirecionamento)
O sistema utiliza a URL e o localStorage para manter o contexto do produto e gerenciar o login:
    1. Usuário Deslogado clica em Comprar em product_detail.php.
    2. JavaScript redireciona para: login.php?redirect={checkout_url}.
        ◦ Exemplo: login.php?redirect=checkout.php?id=123&title=ProdutoX
    3. Em login.php, o usuário preenche as credenciais.
        ◦ Credenciais Válidas (Hardcoded): E-mail: teste@teste.com, Senha: 123456.
        ◦ Autenticação: Ao ser autenticado, armazena userEmail no localStorage.
    4. O JavaScript então redireciona para a URL salva no parâmetro redirect (checkout.php).

3.4. Checkout (checkout.php)
    • Segurança (Simulada): Uso da API navigator.mediaDevices.getUserMedia({ video: true }) para solicitar acesso à câmera. O botão de confirmação de cartão só é habilitado após a permissão da câmera (simulação de reconhecimento facial).
    • Geolocalização: A API navigator.geolocation é utilizada para obter as coordenadas do usuário e simular a informação de frete.

A. Pagamento por Cartão de Crédito
    • Validação JavaScript: A função de validação verifica o número do cartão utilizando uma lógica simplificada baseada no Algoritmo de Luhn (verifica a soma de dígitos e o comprimento), fornecendo feedback visual (is-invalid/is-valid do Bootstrap).
    • Confirmação: O botão "Confirmar Compra" (#confirmCcBtn) é ativado somente se o número do cartão for válido E o acesso à câmera for aprovado.

B. Pagamento por Pix
    • Simulação de Chave: Gera uma string aleatória de 32 caracteres para simular a chave PIX.
    • Timer de Redirecionamento: Um cronômetro de 10 segundos é iniciado via setInterval. Ao zerar, simula a aprovação do pagamento e redireciona para success.php.


3.5. Compra Aprovada (success.php)
    • Relatório: Exibe o resumo da compra (ID, Título, Preço/Desconto simulados) e o método de pagamento, dados que foram passados via URL do checkout.php.
    • Funcionalidade de Impressão: Um botão dedicado executa o método window.print(). O CSS do projeto inclui uma @media print para formatar a página de maneira adequada, ocultando elementos desnecessários (como o próprio botão de imprimir e a navegação).
