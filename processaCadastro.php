<?php
// Recebendo os dados do formulário e armazenando em variáveis
$nome1 = $_POST['nome1'];
$idade2 = $_POST['idade2'];
$profissao3 = $_POST['profissao3'];
$salario4 = $_POST['salario4'];
$experiencia5 = $_POST['experiencia5'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Dados Processados</title>
</head>
<body>

<h2>Dados Recebidos</h2>

<!-- Exibindo cada informação em uma linha usando <p> -->
<p><strong>Nome:</strong> <?php echo $nome1; ?></p>
<p><strong>Idade:</strong> <?php echo $idade2; ?> anos</p>
<p><strong>Profissão:</strong> <?php echo $profissao3; ?></p>
<p><strong>Salário Pretendido:</strong> R$ <?php echo $salario4; ?></p>
<p><strong>Experiência Anterior:</strong> <?php echo $experiencia5; ?></p>

<hr>
<h3>
<?php 
echo "Olá " . $nome1 . "! Seu cadastro para a vaga de " . $profissao3 . " foi recebido com sucesso. Analisaremos sua experiência: \"" . $experiencia5 . "\"."; 
        ?>
</h3>

<br>
<a href="cadastro.html">Voltar ao Formulário</a>

</body>
</html>