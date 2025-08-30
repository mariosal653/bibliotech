<?php
namespace App\Repositories;

class JsonStorage {
    private string $file;

    public function __construct(string $file) {
        $this->file = $file;
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }
    }

    public function all(): array {
        $content = file_get_contents($this->file);
        return json_decode($content, true) ?? [];
    }

    public function saveAll(array $items): void {
        file_put_contents($this->file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function nextId(): int {
        $items = $this->all();
        $max = 0;
        foreach ($items as $it) {
            if (($it['id'] ?? 0) > $max) $max = $it['id'];
        }
        return $max + 1;
    }
}
