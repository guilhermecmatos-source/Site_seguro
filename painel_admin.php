<?php
session_start();
require_once 'config.php';

// Verifica se o admin está logado
if (!isset($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit;
}

// Busca todos os usuários cadastrados
$sql = "SELECT id, cpf, nome_completo, rg, endereco, senha, data_cadastro FROM usuarios ORDER BY data_cadastro DESC";
$stmt = $pdo->query($sql);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1300px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        .header-admin {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #667eea;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .senha-visivel {
            background: #fff3cd;
            font-family: monospace;
            font-weight: bold;
            color: #856404;
        }
        .aviso-didatico {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 5px solid #17a2b8;
        }
        .total-contas {
            background: #28a745;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-admin">
            <h1>👑 Painel Administrativo - Segurança Digital</h1>
            <a href="logout.php" class="logout-btn">Sair</a>
        </div>
        
        <div class="total-contas">
            📊 Total de usuários cadastrados: <?php echo count($usuarios); ?>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>CPF</th>
                    <th>Nome Completo</th>
                    <th>RG</th>
                    <th>Endereço</th>
                    <th>🔓 SENHA (VISÍVEL)</th>
                    <th>Data Cadastro</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?php echo $usuario['id']; ?></td>
                    <td><?php echo htmlspecialchars($usuario['cpf']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['nome_completo']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['rg']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['endereco']); ?></td>
                    <td class="senha-visivel"><?php echo htmlspecialchars($usuario['senha']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($usuario['data_cadastro'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>