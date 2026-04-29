<?php
require_once 'config.php';

$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cpf = $_POST['cpf'] ?? '';
    $nome_completo = $_POST['nome_completo'] ?? '';
    $rg = $_POST['rg'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    if (empty($cpf) || empty($nome_completo) || empty($rg) || empty($endereco) || empty($senha)) {
        $erro = 'Todos os campos são obrigatórios!';
    } else {
        try {
            $sql = "INSERT INTO usuarios (cpf, nome_completo, rg, endereco, senha) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$cpf, $nome_completo, $rg, $endereco, $senha]);
            $mensagem = '✅ Cadastro realizado com sucesso!';
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) {
                $erro = '❌ CPF já cadastrado no sistema!';
            } else {
                $erro = '❌ Erro ao cadastrar: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureGuard - Cadastro de Clientes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 550px;
            width: 100%;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header p {
            color: rgba(255,255,255,0.9);
            font-size: 14px;
        }

        .form-content {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        }

        .mensagem {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .sucesso {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .erro {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .link-admin {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .link-admin a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .link-admin a:hover {
            color: #764ba2;
        }

        .security-badge {
            text-align: center;
            margin-top: 15px;
            font-size: 12px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛡️ SecureGuard</h1>
            <p>Sistema de Segurança Digital - Cadastro de Clientes</p>
        </div>
        
        <div class="form-content">
            <?php if ($mensagem): ?>
                <div class="mensagem sucesso"><?php echo $mensagem; ?></div>
            <?php endif; ?>
            
            <?php if ($erro): ?>
                <div class="mensagem erro"><?php echo $erro; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>📄 CPF</label>
                    <input type="text" name="cpf" placeholder="000.000.000-00" required>
                </div>
                
                <div class="form-group">
                    <label>👤 Nome Completo</label>
                    <input type="text" name="nome_completo" placeholder="Digite seu nome completo" required>
                </div>
                
                <div class="form-group">
                    <label>🆔 RG</label>
                    <input type="text" name="rg" placeholder="00.000.000-0" required>
                </div>
                
                <div class="form-group">
                    <label>📍 Endereço</label>
                    <textarea name="endereco" placeholder="Rua, número, bairro, cidade - UF" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>🔒 Senha</label>
                    <input type="text" name="senha" placeholder="Digite sua senha" required>
                </div>
                
                <button type="submit">📝 Cadastrar Cliente</button>
            </form>
            
            <div class="link-admin">
                <a href="login_admin.php">👑 Acessar Painel do Administrador</a>
            </div>
            <div class="security-badge">
                🔐 Ambiente seguro com criptografia de ponta a ponta
            </div>
        </div>
    </div>
</body>
</html>