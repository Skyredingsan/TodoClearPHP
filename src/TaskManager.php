<?php
class TaskManager {
    private array $tasks;

    public function __construct($tasks) {
        $this->tasks = $tasks;
    }

    public function addTask(string $title): Task {
        $id = empty($this->tasks) ? 1 : max(array_map(fn($t) => $t->getId(), $this->tasks)) + 1;
        $task = new Task($id, $title);
        $this->tasks[] = $task;
        return $task;
    }

    public function listTasks(): array {
        return $this->tasks;
    }

    public function updateTask(int $id, string $newTitle): bool {
        foreach ($this->tasks as $task) {
            if ($task->getID() === $id) {
                $task->setTitle($newTitle);
                return true;
            }
        }
        return false;
    }

    public function deleteTask(int $id): bool {
        foreach ($this->tasks as $index => $task) {
            if ($task->getId() === $id) {
                unset($this->tasks[$index]);
                $this->tasks = array_values($this->tasks);
                return true;
            }
        }
        return false;
    }

    public function markComplete(int $id): bool {
        foreach ($this->tasks as $task) {
            if ($task->getID() === $id) {
                $task->markCompleted();
                return true;
            }
        }
        return false;
    }

    public function unmarkCompleted(int $id): bool {
        foreach ($this->tasks as $task) {
            if ($task->getID() === $id) {
                $task->unmarkCompleted();
                return true;
            }
        }
        return false;
    }

    public function findTasks(string $keyword): array {
        $result = [];
        foreach ($this->tasks as $task) {
            if (stripos($task->getTitle(), $keyword) !== false) {
                $result[] = $task;
            }
        }
        return $result;
    }

    public function filterTasks(bool $isCompleted = true): array {
        $result = [];
        foreach ($this->tasks as $task) {
            if ($task->isCompleted() === $isCompleted) {
                $result[] = $task;
            }
        }
        return $result;
    }
}