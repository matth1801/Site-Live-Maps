<?php
// Dados de conexão com o banco de dados
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "meu_site";

// Conectar ao banco
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verificar conexão
if ($conn->connect_error) {
  die("Erro na conexão: " . $conn->connect_error);
}

// Verificar se os dados foram enviados
if (
  isset($_POST['nome']) &&
  isset($_POST['idade']) && 
  isset($_POST['email']) &&
  isset($_POST['telefone']) &&
  isset($_POST['assunto']) &&
  isset($_POST['mensagem'])
) {
  $nome = $_POST['nome'];
  $idade = $_POST['idade'];
  $email = $_POST['email'];
  $telefone = $_POST['telefone'];
  $assunto = $_POST['assunto'];
  $mensagem = $_POST['mensagem'];

  // Inserir dados no banco
  $sql = "INSERT INTO mensagens (nome, idade, email, telefone, assunto, mensagem) VALUES (?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sssss", $nome, $idade, $email, $telefone, $assunto, $mensagem);

  if ($stmt->execute()) {
    echo "Mensagem enviada com sucesso! Volte para a pagina anterior";
  } else {
    echo "Erro ao salvar: " . $stmt->error;
  }

  $stmt->close();
} else {
  echo "Campos obrigatórios não preenchidos.";
}

$conn->close();
?>