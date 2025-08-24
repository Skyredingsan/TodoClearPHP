<?php

class Storage {
    private string $file;

    public function __construct(string $file) {
        $this->file = $file;
    }

    public function save(array $tasks): void {
        file_put_contents($this->file, json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function load(): array {
        if (!file_exists($this->file)) {
            return [];
        }

        $content = file_get_contents($this->file);
        if (!$content) {
            return [];
        }

        $data = json_decode($content, true);

        if (!is_array($data)) {
            return [];
        }

        return $data;
    }
}
