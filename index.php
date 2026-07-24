<?php
date_default_timezone_set("America/Sao_Paulo");

    echo "================================\n";
    echo "        Cadastro PHP\n";
    echo "================================\n";

    echo "NOME: ";
    $nome = readline();

    echo "SOBRENOME: ";
    $sobrenome = readline();
    $hora = date("H");
    //echo "Agora são: " . date("H:i") . "\n";
        if ($hora >= 6 && $hora < 12) {
            echo "Bom dia, $nome $sobrenome\n";
        } 
        elseif ($hora >= 12 && $hora < 18) {
            echo "Boa tarde, $nome $sobrenome\n";
        } 
        elseif ($hora >= 18 && $hora <= 23) {
            echo "Boa noite, $nome $sobrenome\n";
        } 
        else {
            echo "Boa madrugada, $nome $sobrenome\n";
        }

    echo "\nVamos concluir seu cadastro...\n";

    sleep(2);

    echo "Digite sua data de nascimento (dd/mm/aaaa): ";
    $data = readline();
    $dataNascimento = DateTime::createFromFormat("d/m/Y", $data);
        if (!$dataNascimento) {
            echo "Data inválida!\n";
            exit;
        }
    $dataAtual = new DateTime();
    $idade = $dataNascimento->diff($dataAtual)->y;

    echo "Digite seu CPF (somente números): ";
    $cpf = readline();
    echo "Sexo (M/F): ";
    $sexo = strtoupper(readline());
    echo "Telefone: ";
    $telefone = readline();
    echo "Email: ";
    $email = readline();
    echo "País: ";
    $pais = readline();
    echo "Estado: ";
    $estado = readline();
    echo "Cidade: ";
    $cidade = readline();
    
    sleep(2);

    echo "\n================================\n";
    echo "      Confirmando seus dados\n";
    echo "================================\n";

    echo "Nome: $nome $sobrenome\n";
    echo "Idade: $idade anos\n";
    echo "Data de nascimento: $data\n";
    echo "CPF: $cpf\n";
    echo "Sexo: $sexo\n";
    echo "Telefone: $telefone\n";
    echo "Email: $email\n";
    echo "Localização: $pais, $estado, $cidade\n";

    sleep(2);

    echo "\n================================\n";
    echo "Cadastro está correto? (S/N)\n";
    echo "================================\n";

    $resp = strtoupper(readline());
    if ($resp == "S") {
        echo "\n================================\n";
        echo "Cadastro concluído com sucesso!\n";
        echo "Data: " . date("d/m/Y") . "\n";
        echo "Horário: " . date("H:i:s") . "\n";
        echo "================================\n";
    } 
    elseif ($resp == "N") {
        echo "\nGostaria de cadastrar novamente? (S/N): ";
        $resp2 = strtoupper(readline());
        if ($resp2 == "S") {
            echo "\n================================\n";
            echo "Reiniciando cadastro...\n";
            echo "================================\n";

            sleep(2);

            include("index.php");

        } 
        elseif ($resp2 == "N") {
            echo "\n================================\n";
            echo "Cadastro cancelado!\n";
            echo "Nenhuma informação foi salva.\n";
            echo "================================\n";

        } 
        else {
        echo "Opção inválida!\n";
    }
} 
    else {
        echo "Opção inválida!\n";
}