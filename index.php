<?php
require_once 'src/Task.php';
require_once 'src/TaskManager.php';
require_once 'src/Storage.php';

$storage = new Storage("data.json");

$tasksArray = $storage->load();
$tasks = [];
foreach ($tasksArray as $taskData) {
    $tasks[] = Task::fromArray($taskData);
}

$taskManager = new TaskManager($tasks);

echo "Welcome to ToDo CLI\n";

$userChoise = ['1' => 'listTasks',
    '2' => 'addTask',
    '3' => 'updateTask',
    '4' => 'deleteTask',
    '5' => 'markComplete',
    '6' => 'unmarkCompleted',
    '7' => 'findTasks',
    '8' => 'filterTasks',
    '0' => 'exit'];

while (true) {
    echo "\n===== ToDo CLI =====\n";
    echo "1. Показать все задачи\n";
    echo "2. Добавить задачу\n";
    echo "3. Изменить задачу\n";
    echo "4. Удалить задачу\n";
    echo "5. Отметить как выполненную\n";
    echo "6. Снять отметку выполненной\n";
    echo "7. Найти задачу\n";
    echo "8. Фильтр по статусу\n";
    echo "0. Выход\n";
    echo "Выберите действие: ";

    $choice = trim(fgets(STDIN));

    if (!isset($userChoise[$choice])) {
        echo "Неизвестная команда!\n";
        continue;
    }

    switch ($userChoise[$choice]) {
        case "listTasks":
            $tasks = $taskManager->listTasks();
            foreach ($tasks as $task){
                echo "[{$task->getId()}] {$task->getTitle()} - " . ($task->isCompleted() ? "✅ Выполнена" : "❌ Не выполнена") . "\n";
            }
            break;

        case "addTask":
            echo "\nВведите название задачи: ";
            $title = trim(fgets(STDIN));
            $taskManager->addTask($title);
            $storage->save(array_map(fn($task) => $task->toArray(), $taskManager->listTasks()));
            break;

        case "updateTask":
            echo "\nВведите ID задачи для смены: ";
            $id = (int) trim(fgets(STDIN));
            echo "\nВведите изменения задачи: ";
            $newTitle = trim(fgets(STDIN));
            $taskManager->updateTask($id, $newTitle);
            $storage->save(array_map(fn($task) => $task->toArray(), $taskManager->listTasks()));
            break;

        case "deleteTask":
            echo "\n Введите ID задачи для удаления: ";
            $id = (int) trim(fgets(STDIN));
            $taskManager->deleteTask($id);
            $storage->save(array_map(fn($task) => $task->toArray(), $taskManager->listTasks()));
            break;

        case "markComplete":
            echo "\nВведите ID задачи для отметки выполненной: ";
            $id = (int) trim(fgets(STDIN));
            $taskManager->markComplete($id);
            $storage->save(array_map(fn($task) => $task->toArray(), $taskManager->listTasks()));
            break;

        case "unmarkCompleted":
            echo "\nВведите ID задачи для удаления отметки выполнения: ";
            $id = (int) trim(fgets(STDIN));
            $taskManager->unmarkCompleted($id);
            $storage->save(array_map(fn($task) => $task->toArray(), $taskManager->listTasks()));
            break;

        case "findTasks":
            echo "\nВведите ключевое слово: ";
            $keywords = trim(fgets(STDIN));
            $found = $taskManager->findTasks($keywords);
            if (!empty($found)) {
                foreach ($found as $task) {
                    echo "[{$task->getID()}] {$task->getTitle()} - " . ($task->isCompleted() ? "✅ Выполнена" : "❌ Не выполнена") . "\n";
                }
            } else {
                echo "Задачи не найдены\n";
            }
            break;

        case "filterTasks":
            echo "Показать только выполненные? (yes/no): ";
            $answer = trim(fgets(STDIN));
            if ($answer == "yes") {
                $tasks = $taskManager->filterTasks(true);
            } else {
                $tasks = $taskManager->filterTasks(false);
            }
            foreach ($tasks as $task) {
                echo "[{$task->getID()}] {$task->getTitle()} - " . ($task->isCompleted() ? "✅ Выполнена" : "❌ Не выполнена") . "\n";
            }
            break;

        case "exit":
            echo "Сохраняем задачи и выходим...\n";
            $storage->save(array_map(fn($task) => $task->toArray(), $taskManager->listTasks()));
            exit;

        default:
            echo "Неизвестная команда!\n";
    }
}


