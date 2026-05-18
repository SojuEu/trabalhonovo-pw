<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Exemplo PHP PW1</title>
	<link rel="icon" type="image/icon" href="img/icon.png">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/estilo.css">
	<style>
		body {
			background-color: #f8f9fa;
		}

		.centraliza {
			text-align: center;
		}

		.foto {
			width: 150px;
			cursor: pointer;
			transition: transform 0.3s ease;
		}

		.foto:hover {
			transform: scale(1.05);
		}

		.titulo-secao {
			font-size: 22px;
			font-weight: 600;
			color: #333;
			margin-bottom: 20px;
			margin-top: 30px;
		}

		.btn-adicionar {
			background-color: #28a745;
			border: 1px solid #28a745;
			color: white;
			padding: 8px 16px;
			text-decoration: none;
			border-radius: 4px;
			display: inline-block;
			margin-bottom: 20px;
			transition: background-color 0.3s ease;
		}

		.btn-adicionar:hover {
			background-color: #218838;
			text-decoration: none;
		}

		table {
			background-color: white;
			border-collapse: collapse;
			box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
		}

		table thead {
			background-color: #f0f0f0;
			border-bottom: 2px solid #dee2e6;
		}

		table th {
			padding: 12px;
			text-align: left;
			font-weight: 600;
			color: #333;
			font-size: 13px;
			text-transform: uppercase;
		}

		table td {
			padding: 12px;
			border-bottom: 1px solid #dee2e6;
		}

		table tbody tr:hover {
			background-color: #f5f5f5;
		}

		table tbody tr:last-child td {
			border-bottom: none;
		}

		.img-thumbnail {
			border: 1px solid #dee2e6;
			padding: 4px;
			border-radius: 4px;
		}

		.mensagem-vazio {
			background-color: #e2e3e5;
			border: 1px solid #d3d4d5;
			color: #666;
			padding: 16px;
			border-radius: 4px;
			text-align: center;
		}

		.container-listagem {
			margin-top: 30px;
			margin-bottom: 30px;
		}
	</style>
</head>

<body>
	<main class="container container-listagem">
		<div class="titulo-secao">Listagem de Produtos</div>

		<a href="adicionar_produto.php" class="btn-adicionar">+ Adicionar Novo Produto</a>

		<?php
		try {
			include "conexao.php";

			// Alterado para ORDER BY id para ordenar por ID
			$sql = "SELECT * FROM tabelaimg ORDER BY id ASC";
			$query = $conexao->query($sql);

			if (!$query) {
				throw new Exception('Query Inválida: ' . $conexao->error);
			}

			if ($query->num_rows === 0) {
				echo "<div class=\"mensagem-vazio\">";
				echo "<p>Nenhum produto cadastrado. <a href=\"adicionar_produto.php\">Clique aqui</a> para adicionar um.</p>";
				echo "</div>";
			} else {
				echo "<table class=\"table\">\n";
				echo '<thead>
					<tr>
						<th width="50px">ID</th>
						<th width="80px">Código</th>
						<th width="250px">Produto</th>
						<th width="100px">Valor</th>
						<th width="150px">Imagem</th>
					</tr>
				</thead>
				<tbody>';

				while ($dados = $query->fetch_assoc()) {
					$id = htmlspecialchars($dados['id']);
					$codigo = htmlspecialchars($dados['codigo']);
					$produto = htmlspecialchars($dados['produto']);
					$valor = number_format($dados['valor'], 2, ",", ".");

					if (empty($dados["imagem"])) {
						$imagem = "SemImagem.png";
					} else {
						$imagem = htmlspecialchars($dados["imagem"]);
					}

					echo "<tr>\n";
					echo "<td class=\"centraliza\"><strong>$id</strong></td>\n";
					echo "<td class=\"centraliza\">$codigo</td>\n";
					echo "<td>$produto</td>\n";
					echo "<td class=\"centraliza\"><strong>R$ $valor</strong></td>\n";
					echo "<td class=\"centraliza\">\n";
					echo "<a href=\"verproduto.php?id=$id\">\n";
					echo "<img src=\"img/$imagem\" class=\"foto img-thumbnail\" alt=\"$produto\">\n";
					echo "</a>\n";
					echo "</td>\n";
					echo "</tr>";
				}

				echo '</tbody>
				</table>';
			}

		} catch (Exception $e) {
			echo "<div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">\n";
			echo "<h4>Erro ao carregar produtos:</h4>\n";
			echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>\n";
			echo "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>\n";
			echo "</div>\n";
		}
		?>
	</main>
	<script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>
