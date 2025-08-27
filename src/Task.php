<?php

class Task {
    private int $id;
    private string $title;
    private bool $isCompleted;

    public function __construct(int $id, string $title, bool $isCompleted = false) {
        $this->id = $id;
        $this->title = $title;
        $this->isCompleted = $isCompleted;
    }

    public function getID() : int {
        return $this->id;
    }

    public function getTitle() : string {
        return $this->title;
    }

    public function isCompleted() : bool {
        return $this->isCompleted;
    }

    public function markCompleted() : void {
        $this->isCompleted = true;
    }
    public function unmarkCompleted() : void {
        $this->isCompleted = false;
    }

    public function setTitle(string $title) : void {
        $this->title = $title;
    }

    public function toArray() : array {
        return [
            "id" => $this->id,
            "title" => $this->title,
            "isCompleted" => $this->isCompleted
        ];
    }

    /**
     * @throws Exception
     */
    static function fromArray(array $array) : Task {
        if (!isset($array["id"], $array["title"], $array["isCompleted"])) {
            throw new Exception("Task array has to be set prior to completed");
        }
        else {
            return new Task(
            (int) $array["id"],
            (string) $array["title"],
            (bool) $array["isCompleted"]);
        }
    }
}