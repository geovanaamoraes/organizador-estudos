<?php

function addTask(&$tasks, $task) {
    if (empty($task)) return false;
    $tasks[] = ["task" => $task, "done" => false];
    return true;
}

function completeTask(&$tasks, $index) {
    if (!isset($tasks[$index])) return false;
    $tasks[$index]["done"] = true;
    return true;
}

function removeTask(&$tasks, $index) {
    if (!isset($tasks[$index])) return false;
    array_splice($tasks, $index, 1);
    return true;
}