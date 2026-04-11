<?php

$tasks = [];

function addTask(&$tasks, $task) {
    if (empty($task)) {
        echo "Tarefa inválida!\n";
        return;
    }
    $tasks[] = ["task" => $task, "done" => false];
}

function listTasks($tasks) {
    if (empty($tasks)) {
        echo "Nenhuma tarefa cadastrada.\n";
        return;
    }

    foreach ($tasks as $i => $t) {
        $status = $t["done"] ? "✔" : "✘";
        echo "$i - {$t['task']} [$status]\n";
    }
}

function completeTask(&$tasks, $index) {
    if (!isset($tasks[$index])) {
        echo "Índice inválido!\n";
        return;
    }
    $tasks[$index]["done"] = true;
}

function removeTask(&$tasks, $index) {
    if (!isset($tasks[$index])) {
        echo "Índice inválido!\n";
        return;
    }
    array_splice($tasks, $index, 1);
}

while (true) {
    echo "\n1-Adicionar 2-Listar 3-Concluir 4-Remover 0-Sair\n";
    $option = readline("Escolha: ");

    if ($option == 1) {
        $task = readline("Digite a tarefa: ");
        addTask($tasks, $task);
    } elseif ($option == 2) {
        listTasks($tasks);
    } elseif ($option == 3) {
        $i = readline("Índice: ");
        completeTask($tasks, $i);
    } elseif ($option == 4) {
        $i = readline("Índice: ");
        removeTask($tasks, $i);
    } elseif ($option == 0) {
        break;
    }
}