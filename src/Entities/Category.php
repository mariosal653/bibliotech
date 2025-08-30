<?php
namespace App\Entities;

class Category {
    private int $id;
    private string $name;

    public function __construct(int $id, string $name) {
        $this->id = $id;
        $this->name = $name;
    }
    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }

    public function toArray(): array {
        return ['id' => $this->id, 'name' => $this->name];
    }

    public static function fromArray(array $data): self {
        return new self($data['id'], $data['name']);
    }
}
