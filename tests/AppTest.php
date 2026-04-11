<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/app.php';

class AppTest extends TestCase {

    public function testAddTask() {
        $tasks = [];
        addTask($tasks, "Estudar");
        $this->assertEquals("Estudar", $tasks[0]["task"]);
    }

    public function testInvalidTask() {
        $tasks = [];
        addTask($tasks, "");
        $this->assertEmpty($tasks);
    }

    public function testRemoveTask() {
        $tasks = [["task" => "Teste", "done" => false]];
        removeTask($tasks, 0);
        $this->assertCount(0, $tasks);
    }
}