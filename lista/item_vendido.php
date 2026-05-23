<?php
include("conexao.php");

$item_id = $_POST["item_id"] ?? null;
$convidado_id = $_POST["convidado_id"] ?? null;


// validação básica
if(empty($item_id) || empty($convidado_id)){
    
    echo "<script>
            alert('Selecione um convidado.');
            history.back();
          </script>";
    exit;
}


// atualizar item
$sql = "UPDATE lista_itens
        SET vendido = 1,
            convidado_id = $convidado_id
        WHERE id = $item_id";

if(!$conn->query($sql)){
    
    die("Erro ao atualizar: " . $conn->error);
}


// voltar para a lista
echo "<script>
        alert('Item marcado como comprado com sucesso!');
        history.back();
      </script>";
?>