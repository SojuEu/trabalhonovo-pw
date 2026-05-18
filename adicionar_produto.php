<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Adicionar Produto</title>
	<link rel="icon" type="image/icon" href="img/icon.png">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/estilo.css">
	<style>
		body {
			background-color: #f8f9fa;
		}

		.container-form {
			margin-top: 30px;
			margin-bottom: 30px;
		}

		.card-form {
			border: 1px solid #dee2e6;
			border-radius: 4px;
			background-color: #ffffff;
			box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
		}

		.card-form .card-body {
			padding: 30px;
		}

		.titulo-pagina {
			font-size: 24px;
			font-weight: 600;
			color: #333;
			margin-bottom: 10px;
		}

		.subtitulo {
			font-size: 14px;
			color: #666;
			margin-bottom: 30px;
		}

		.form-group-custom {
			margin-bottom: 24px;
		}

		.form-group-custom label {
			display: block;
			color: #333;
			font-size: 14px;
			font-weight: 600;
			margin-bottom: 8px;
		}

		.form-group-custom input,
		.form-group-custom textarea {
			width: 100%;
			padding: 10px 12px;
			border: 1px solid #dee2e6;
			border-radius: 4px;
			font-size: 14px;
			font-family: inherit;
			box-sizing: border-box;
		}

		.form-group-custom input:focus,
		.form-group-custom textarea:focus {
			outline: none;
			border-color: #007bff;
			box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
		}

		.form-group-custom textarea {
			resize: vertical;
			min-height: 100px;
		}

		.form-group-custom.erro input,
		.form-group-custom.erro textarea {
			border-color: #dc3545;
		}

		.form-group-custom.erro .erro-mensagem {
			color: #dc3545;
			font-size: 12px;
			margin-top: 4px;
		}

		.grupo-inline {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 20px;
		}

		.btn-editar-id-codigo {
			background-color: transparent;
			border: 1px solid #dee2e6;
			color: #666;
			padding: 6px 12px;
			font-size: 12px;
			border-radius: 4px;
			cursor: pointer;
			margin-left: 8px;
			transition: all 0.2s;
		}

		.btn-editar-id-codigo:hover {
			background-color: #e9ecef;
			border-color: #999;
		}

		.btn-editar-id-codigo.ativo {
			background-color: #007bff;
			border-color: #007bff;
			color: white;
		}

		.label-com-botao {
			display: flex;
			align-items: center;
			justify-content: space-between;
		}

		.info-auto {
			display: flex;
			align-items: center;
			gap: 8px;
		}

		.badge-auto {
			background-color: #e7f3ff;
			color: #0056b3;
			padding: 2px 8px;
			border-radius: 3px;
			font-size: 11px;
			font-weight: 600;
		}

		.grupo-botoes {
			display: flex;
			gap: 10px;
			margin-top: 30px;
		}

		.btn-salvar {
			padding: 10px 20px;
			background-color: #28a745;
			border: 1px solid #28a745;
			color: white;
			text-decoration: none;
			border-radius: 4px;
			font-size: 14px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.2s;
		}

		.btn-salvar:hover {
			background-color: #218838;
			border-color: #218838;
		}

		.btn-cancelar {
			padding: 10px 20px;
			background-color: #e9ecef;
			border: 1px solid #dee2e6;
			color: #333;
			text-decoration: none;
			border-radius: 4px;
			font-size: 14px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.2s;
		}

		.btn-cancelar:hover {
			background-color: #dee2e6;
		}

		.preview-imagem {
			display: none;
			margin-top: 12px;
			padding: 12px;
			background-color: #f8f9fa;
			border: 1px solid #dee2e6;
			border-radius: 4px;
			text-align: center;
		}

		.preview-imagem img {
			max-width: 150px;
			max-height: 200px;
			object-fit: contain;
		}

		.sucesso-alert {
			background-color: #d4edda;
			border: 1px solid #c3e6cb;
			color: #155724;
			padding: 12px;
			border-radius: 4px;
			margin-bottom: 20px;
		}

		.erro-alert {
			background-color: #f8d7da;
			border: 1px solid #f5c6cb;
			color: #721c24;
			padding: 12px;
			border-radius: 4px;
			margin-bottom: 20px;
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

		@media (max-width: 576px) {
			.grupo-inline {
				grid-template-columns: 1fr;
			}

			.grupo-botoes {
				flex-direction: column;
			}

			.btn-salvar,
			.btn-cancelar {
				width: 100%;
			}

			.label-com-botao {
				flex-direction: column;
				align-items: flex-start;
				gap: 8px;
			}

			.btn-editar-id-codigo {
				margin-left: 0;
				align-self: flex-start;
			}
		}
	</style>
</head>

<body>
	<main class="container container-form">
		<div class="breadcrumb-custom">
			<a href="index.php">Produtos</a> / Adicionar Novo
		</div>

		<?php
		include "conexao.php";

		$produto_criado = false;
		$novo_id = null;
		$novo_codigo = null;
		$erro = null;
		$campos = [
			'id' => '',
			'codigo' => '',
			'produto' => '',
			'descricao' => '',
			'valor' => '',
			'imagem' => ''
		];
		$erros_campo = [];
		$editavel = [
			'id' => false,
			'codigo' => false
		];

		// Gera próximo ID e código automaticamente
		function gerarProximoID($conexao) {
			$sql = "SELECT MAX(id) as max_id FROM tabelaimg";
			$result = $conexao->query($sql);
			$row = $result->fetch_assoc();
			return ($row['max_id'] ?? 0) + 1;
		}

		function gerarProxmoCodigo($conexao) {
			$sql = "SELECT MAX(CAST(codigo AS UNSIGNED)) as max_codigo FROM tabelaimg WHERE codigo REGEXP '^[0-9]+$'";
			$result = $conexao->query($sql);
			$row = $result->fetch_assoc();
			$proximo = ($row['max_codigo'] ?? 0) + 1;
			return str_pad($proximo, 6, "0", STR_PAD_LEFT);
		}

		// Primeira carga - gera ID e código automaticamente
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$campos['id'] = gerarProximoID($conexao);
			$campos['codigo'] = gerarProxmoCodigo($conexao);
		}

		// Processa formulário
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			// Repopula campos
			$campos['id'] = $_POST['id'] ?? '';
			$campos['codigo'] = $_POST['codigo'] ?? '';
			$campos['produto'] = $_POST['produto'] ?? '';
			$campos['descricao'] = $_POST['descricao'] ?? '';
			$campos['valor'] = $_POST['valor'] ?? '';
			$campos['imagem'] = $_POST['imagem'] ?? '';

			// Validação do ID
			if (empty($campos['id'])) {
				$erros_campo['id'] = "ID é obrigatório";
			} elseif (!ctype_digit($campos['id'])) {
				$erros_campo['id'] = "ID deve conter apenas números";
			} elseif ($campos['id'] <= 0) {
				$erros_campo['id'] = "ID deve ser maior que 0";
			} else {
				// Verifica se ID já existe
				$sql_check = "SELECT id FROM tabelaimg WHERE id = ?";
				$stmt_check = $conexao->prepare($sql_check);
				$stmt_check->bind_param("i", $campos['id']);
				$stmt_check->execute();
				if ($stmt_check->get_result()->num_rows > 0) {
					$erros_campo['id'] = "Este ID já existe no banco de dados";
				}
			}

			// Validação do Código
			if (empty($campos['codigo'])) {
				$erros_campo['codigo'] = "Código é obrigatório";
			} elseif (strlen($campos['codigo']) > 50) {
				$erros_campo['codigo'] = "Código não pode ter mais de 50 caracteres";
			} else {
				// Verifica se código já existe
				$sql_check = "SELECT codigo FROM tabelaimg WHERE codigo = ?";
				$stmt_check = $conexao->prepare($sql_check);
				$stmt_check->bind_param("s", $campos['codigo']);
				$stmt_check->execute();
				if ($stmt_check->get_result()->num_rows > 0) {
					$erros_campo['codigo'] = "Este código já existe no banco de dados";
				}
			}

			// Validação do Produto
			if (empty($campos['produto'])) {
				$erros_campo['produto'] = "Nome do produto é obrigatório";
			} elseif (strlen($campos['produto']) > 100) {
				$erros_campo['produto'] = "Produto não pode ter mais de 100 caracteres";
			}

			// Validação da Descrição
			if (empty($campos['descricao'])) {
				$erros_campo['descricao'] = "Descrição é obrigatória";
			} elseif (strlen($campos['descricao']) > 500) {
				$erros_campo['descricao'] = "Descrição não pode ter mais de 500 caracteres";
			}

			// Validação do Valor
			if (empty($campos['valor'])) {
				$erros_campo['valor'] = "Valor é obrigatório";
			} else {
				$valor_limpo = str_replace(',', '.', $campos['valor']);
				if (!is_numeric($valor_limpo) || $valor_limpo <= 0) {
					$erros_campo['valor'] = "Valor deve ser um número maior que 0";
				}
			}

			// Se não há erros, insere no banco
			if (empty($erros_campo)) {
				try {
					$valor_limpo = floatval(str_replace(',', '.', $campos['valor']));
					$sql = "INSERT INTO tabelaimg (id, codigo, produto, descricao, valor, imagem) VALUES (?, ?, ?, ?, ?, ?)";
					$stmt = $conexao->prepare($sql);
					$stmt->bind_param("isssds", $campos['id'], $campos['codigo'], $campos['produto'], $campos['descricao'], $valor_limpo, $campos['imagem']);
					$stmt->execute();

					$novo_id = $campos['id'];
					$novo_codigo = $campos['codigo'];
					$produto_criado = true;
					$campos = [
						'id' => '',
						'codigo' => '',
						'produto' => '',
						'descricao' => '',
						'valor' => '',
						'imagem' => ''
					];
					// Gera novos valores para próximo produto
					$campos['id'] = gerarProximoID($conexao);
					$campos['codigo'] = gerarProxmoCodigo($conexao);
				} catch (Exception $e) {
					$erro = "Erro ao inserir produto: " . htmlspecialchars($e->getMessage());
				}
			}
		}
		?>

		<?php if ($produto_criado): ?>
		<div class="sucesso-alert">
			<strong>✓ Sucesso!</strong> Produto criado com ID <strong><?php echo $novo_id; ?></strong> e código <strong><?php echo $novo_codigo; ?></strong>
			<br><a href="verproduto.php?id=<?php echo $novo_id; ?>" style="color: #155724; text-decoration: underline;">Ver produto</a>
		</div>
		<?php endif; ?>

		<?php if ($erro): ?>
		<div class="erro-alert">
			<strong>✗ Erro:</strong> <?php echo $erro; ?>
		</div>
		<?php endif; ?>

		<div class="card card-form">
			<div class="card-body">
				<h1 class="titulo-pagina">Adicionar Novo Produto</h1>
				<p class="subtitulo">Preencha os dados do novo produto. ID e Código são gerados automaticamente.</p>

				<form method="POST">
					<div class="grupo-inline">
						<div class="form-group-custom <?php echo isset($erros_campo['id']) ? 'erro' : ''; ?>">
							<div class="label-com-botao">
								<label>ID do Produto</label>
								<div class="info-auto">
									<span class="badge-auto">AUTO</span>
									<button type="button" class="btn-editar-id-codigo" id="btn-editar-id" onclick="toggleEditarID()">Editar</button>
								</div>
							</div>
							<input type="text" name="id" id="input-id" value="<?php echo htmlspecialchars($campos['id']); ?>" readonly>
							<?php if (isset($erros_campo['id'])): ?>
							<div class="erro-mensagem"><?php echo $erros_campo['id']; ?></div>
							<?php endif; ?>
						</div>

						<div class="form-group-custom <?php echo isset($erros_campo['codigo']) ? 'erro' : ''; ?>">
							<div class="label-com-botao">
								<label>Código do Produto</label>
								<div class="info-auto">
									<span class="badge-auto">AUTO</span>
									<button type="button" class="btn-editar-id-codigo" id="btn-editar-codigo" onclick="toggleEditarCodigo()">Editar</button>
								</div>
							</div>
							<input type="text" name="codigo" id="input-codigo" value="<?php echo htmlspecialchars($campos['codigo']); ?>" readonly>
							<?php if (isset($erros_campo['codigo'])): ?>
							<div class="erro-mensagem"><?php echo $erros_campo['codigo']; ?></div>
							<?php endif; ?>
						</div>
					</div>

					<div class="form-group-custom <?php echo isset($erros_campo['produto']) ? 'erro' : ''; ?>">
						<label for="produto">Nome do Produto *</label>
						<input type="text" id="produto" name="produto" value="<?php echo htmlspecialchars($campos['produto']); ?>" placeholder="Ex: Notebook Dell">
						<?php if (isset($erros_campo['produto'])): ?>
						<div class="erro-mensagem"><?php echo $erros_campo['produto']; ?></div>
						<?php endif; ?>
					</div>

					<div class="form-group-custom <?php echo isset($erros_campo['descricao']) ? 'erro' : ''; ?>">
						<label for="descricao">Descrição do Produto *</label>
						<textarea id="descricao" name="descricao" placeholder="Descreva o produto..."><?php echo htmlspecialchars($campos['descricao']); ?></textarea>
						<?php if (isset($erros_campo['descricao'])): ?>
						<div class="erro-mensagem"><?php echo $erros_campo['descricao']; ?></div>
						<?php endif; ?>
					</div>

					<div class="grupo-inline">
						<div class="form-group-custom <?php echo isset($erros_campo['valor']) ? 'erro' : ''; ?>">
							<label for="valor">Valor (R$) *</label>
							<input type="text" id="valor" name="valor" value="<?php echo htmlspecialchars($campos['valor']); ?>" placeholder="Ex: 1.234,50">
							<?php if (isset($erros_campo['valor'])): ?>
							<div class="erro-mensagem"><?php echo $erros_campo['valor']; ?></div>
							<?php endif; ?>
						</div>

						<div class="form-group-custom">
							<label for="imagem">Nome da Imagem (opcional)</label>
							<input type="text" id="imagem" name="imagem" value="<?php echo htmlspecialchars($campos['imagem']); ?>" placeholder="Ex: notebook.jpg">
						</div>
					</div>

					<?php if (!empty($campos['imagem'])): ?>
					<div class="preview-imagem" id="preview-imagem" style="display: block;">
						<img src="img/<?php echo htmlspecialchars($campos['imagem']); ?>" alt="Preview">
						<p style="margin-top: 8px; font-size: 12px; color: #666;"><?php echo htmlspecialchars($campos['imagem']); ?></p>
					</div>
					<?php else: ?>
					<div class="preview-imagem" id="preview-imagem"></div>
					<?php endif; ?>

					<div class="grupo-botoes">
						<button type="submit" class="btn-salvar">✓ Salvar Produto</button>
						<a href="index.php" class="btn-cancelar">✕ Cancelar</a>
					</div>
				</form>
			</div>
		</div>
	</main>

	<script src="js/bootstrap.bundle.min.js"></script>
	<script>
		function toggleEditarID() {
			const input = document.getElementById('input-id');
			const btn = document.getElementById('btn-editar-id');
			
			if (input.readOnly) {
				input.readOnly = false;
				btn.classList.add('ativo');
				input.focus();
			} else {
				input.readOnly = true;
				btn.classList.remove('ativo');
			}
		}

		function toggleEditarCodigo() {
			const input = document.getElementById('input-codigo');
			const btn = document.getElementById('btn-editar-codigo');
			
			if (input.readOnly) {
				input.readOnly = false;
				btn.classList.add('ativo');
				input.focus();
			} else {
				input.readOnly = true;
				btn.classList.remove('ativo');
			}
		}

		// Preview de imagem
		document.getElementById('imagem').addEventListener('change', function() {
			const nomeImagem = this.value;
			const preview = document.getElementById('preview-imagem');
			
			if (nomeImagem) {
				preview.innerHTML = `<img src="img/${nomeImagem}" alt="Preview" onerror="this.src='img/SemImagem.png'"><p style="margin-top: 8px; font-size: 12px; color: #666;">${nomeImagem}</p>`;
				preview.style.display = 'block';
			} else {
				preview.innerHTML = '';
				preview.style.display = 'none';
			}
		});
	</script>
</body>

</html>