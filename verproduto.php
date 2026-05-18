<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Detalhes do Produto</title>
	<link rel="icon" type="image/icon" href="img/icon.png">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/estilo.css">
	<style>
		body {
			background-color: #f8f9fa;
		}

		.container-produto {
			margin-top: 30px;
			margin-bottom: 30px;
		}

		.card-produto {
			border: 1px solid #dee2e6;
			border-radius: 4px;
			background-color: #ffffff;
		}

		.card-produto .card-body {
			padding: 24px;
		}

		.imagem-container {
			padding: 20px;
			background-color: #f8f9fa;
			border-bottom: 1px solid #dee2e6;
			text-align: center;
		}

		.imagem-container img {
			max-width: 300px;
			max-height: 400px;
			object-fit: contain;
		}

		.info-label {
			color: #666;
			font-size: 12px;
			font-weight: 600;
			text-transform: uppercase;
			margin-bottom: 4px;
		}

		.info-value {
			color: #333;
			font-size: 16px;
			margin-bottom: 20px;
		}

		.preco-destaque {
			font-size: 24px;
			font-weight: bold;
			color: #333;
			margin: 20px 0;
		}

		.descricao-container {
			background-color: #f8f9fa;
			padding: 16px;
			border: 1px solid #dee2e6;
			border-radius: 4px;
			margin: 20px 0;
		}

		.descricao-container p {
			margin: 0;
			color: #555;
			line-height: 1.6;
		}

		.botoes-container {
			margin-top: 20px;
			display: flex;
			gap: 10px;
		}

		.btn-voltar {
			padding: 8px 16px;
			background-color: #e9ecef;
			border: 1px solid #dee2e6;
			color: #333;
			text-decoration: none;
			border-radius: 4px;
			font-size: 14px;
		}

		.btn-voltar:hover {
			background-color: #dee2e6;
			color: #333;
			text-decoration: none;
		}

		.btn-comprar {
			padding: 8px 16px;
			background-color: #007bff;
			border: 1px solid #007bff;
			color: white;
			text-decoration: none;
			border-radius: 4px;
			font-size: 14px;
		}

		.btn-comprar:hover {
			background-color: #0056b3;
			border-color: #0056b3;
			text-decoration: none;
		}

		.breadcrumb-custom {
			background-color: transparent;
			padding: 0;
			margin-bottom: 20px;
		}

		.breadcrumb-custom a {
			color: #007bff;
			text-decoration: none;
			font-size: 14px;
		}

		.breadcrumb-custom a:hover {
			text-decoration: underline;
		}

		.titulo-pagina {
			font-size: 20px;
			font-weight: 600;
			color: #333;
			margin-bottom: 20px;
		}

		.erro-alert {
			background-color: #f8d7da;
			border: 1px solid #f5c6cb;
			color: #721c24;
			padding: 12px;
			border-radius: 4px;
			margin-top: 20px;
		}

		.debug-info {
			background-color: #e7f3ff;
			border: 1px solid #b3d9ff;
			color: #004085;
			padding: 12px;
			border-radius: 4px;
			margin-top: 10px;
			font-size: 12px;
			font-family: monospace;
		}

		.grid-info {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 30px;
			margin-bottom: 20px;
		}

		@media (max-width: 576px) {
			.grid-info {
				grid-template-columns: 1fr;
			}

			.imagem-container img {
				max-width: 200px;
			}

			.botoes-container {
				flex-direction: column;
			}
		}
	</style>
</head>

<body>
	<main class="container container-produto">
		<?php
		// ========== RECUPERAÇÃO E VALIDAÇÃO DE PARÂMETROS DA URL ==========
		
		$produto_encontrado = false;
		$erro_mensagem = "";
		$id = null;
		$debug_info = [];

		// 1. Verificar se o parâmetro 'id' existe na URL
		if (!isset($_GET["id"])) {
			$erro_mensagem = "Parâmetro 'id' não encontrado na URL.";
			$debug_info[] = "Status: Parâmetro ausente";
		} else {
			$id_raw = $_GET["id"];
			$debug_info[] = "Valor recebido (raw): " . htmlspecialchars($id_raw);

			// 2. Verificar se o valor não está vazio
			if (empty(trim($id_raw))) {
				$erro_mensagem = "O parâmetro 'id' não pode estar vazio.";
				$debug_info[] = "Status: Parâmetro vazio";
			} else {
				// 3. Verificar se contém apenas números
				if (!ctype_digit($id_raw)) {
					$erro_mensagem = "O parâmetro 'id' deve conter apenas números.";
					$debug_info[] = "Status: Contém caracteres inválidos";
					$debug_info[] = "Caracteres encontrados: " . implode(", ", str_split($id_raw));
				} else {
					// 4. Converter para inteiro
					$id = intval($id_raw);
					$debug_info[] = "Valor convertido (inteiro): " . $id;

					// 5. Verificar se está dentro de um intervalo válido (ex: entre 1 e 999999)
					$id_minimo = 1;
					$id_maximo = 999999;

					if ($id < $id_minimo || $id > $id_maximo) {
						$erro_mensagem = "O ID deve estar entre $id_minimo e $id_maximo.";
						$debug_info[] = "Status: ID fora do intervalo permitido ($id_minimo - $id_maximo)";
					} else {
						$debug_info[] = "Status: Parâmetro válido ✓";

						// ========== CONSULTA AO BANCO DE DADOS ==========
						try {
							include "conexao.php";

							// Query com prepared statement para segurança
							$sql = "SELECT * FROM tabelaimg WHERE id = ?";
							$stmt = $conexao->prepare($sql);

							if (!$stmt) {
								throw new Exception("Erro na preparação da query: " . $conexao->error);
							}

							$stmt->bind_param("i", $id);
							$stmt->execute();
							$query = $stmt->get_result();

							$debug_info[] = "Linhas retornadas do BD: " . $query->num_rows;

							if ($query->num_rows === 0) {
								$erro_mensagem = "Produto com ID $id não encontrado no banco de dados.";
								$debug_info[] = "Status BD: Produto não existe";
							} else {
								$dados = $query->fetch_assoc();
								$debug_info[] = "Status BD: Produto encontrado ✓";

								// Sanitização dos dados
								$produto = htmlspecialchars($dados["produto"]);
								$codigo = htmlspecialchars($dados["codigo"]);
								$descricao = htmlspecialchars($dados["descricao"]);
								$valor = number_format($dados['valor'], 2, ",", ".");

								if (empty($dados['imagem'])) {
									$imagem = 'SemImagem.png';
								} else {
									$imagem = htmlspecialchars($dados['imagem']);
								}

								$produto_encontrado = true;
								$debug_info[] = "Status Final: Produto carregado com sucesso ✓";
							}

							$stmt->close();

						} catch (Exception $e) {
							$erro_mensagem = htmlspecialchars($e->getMessage());
							$debug_info[] = "Erro BD: " . $erro_mensagem;
						}
					}
				}
			}
		}

		// ========== FIM DA VALIDAÇÃO ==========
		?>

		<!-- Breadcrumb -->
		<div class="breadcrumb-custom">
			<a href="index.php">Produtos</a> / Detalhes
		</div>

		<?php if ($produto_encontrado): ?>

			<div class="titulo-pagina">Detalhes do Produto</div>

			<div class="card card-produto">
				<div class="imagem-container">
					<img src="img/<?php echo $imagem; ?>" alt="<?php echo $produto; ?>">
				</div>

				<div class="card-body">
					<div class="grid-info">
						<div>
							<div class="info-label">Produto</div>
							<div class="info-value"><?php echo $produto; ?></div>

							<div class="info-label">Código</div>
							<div class="info-value"><?php echo $codigo; ?></div>
						</div>

						<div>
							<div class="info-label">Preço</div>
							<div class="preco-destaque">R$ <?php echo $valor; ?></div>

							<div class="info-label">ID</div>
							<div class="info-value"><?php echo $id; ?></div>
						</div>
					</div>

					<div class="info-label">Descrição</div>
					<div class="descricao-container">
						<p><?php echo $descricao; ?></p>
					</div>

					<div class="botoes-container">
						<a href="index.php" class="btn-voltar">← Voltar</a>
						<a href="#" class="btn-comprar">Adicionar ao Carrinho</a>
					</div>
				</div>
			</div>

		<?php else: ?>

			<div class="titulo-pagina">Erro ao Carregar Produto</div>

			<div class="erro-alert">
				<strong>Erro:</strong> <?php echo $erro_mensagem; ?>
			</div>

			<!-- Debug Info (remova em produção) -->
			<div class="debug-info">
				<strong>Informações de Debug:</strong><br>
				<?php 
					foreach ($debug_info as $info) {
						echo "→ " . htmlspecialchars($info) . "<br>";
					}
				?>
			</div>

			<div style="margin-top: 20px;">
				<a href="index.php" class="btn-voltar">← Voltar para Produtos</a>
			</div>

		<?php endif; ?>

	</main>

	<script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>