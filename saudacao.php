<?php

function darSaudacao($nome) {
    echo "Saudações, $nome!";
}

$nome = $_GET['nome'];
darSaudacao($nome);
?>