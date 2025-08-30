<?php
namespace App\Entities;

class Book {
    private int $id;
    private string $title;
    private int $authorId;
    private int $categoryId;
    private bool $available;

    public function __construct(int $id, string $title, int $authorId, int $categoryId, bool $available = true) {
        $this->id = $id;
        $this->title = $title;
        $this->authorId = $authorId;
        $this->categoryId = $categoryId;
        $this->available = $available;
    }

    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): void { $this->title = $title; }
    public function getAuthorId(): int { return $this->authorId; }
    public function setAuthorId(int $id): void { $this->authorId = $id; }
    public function getCategoryId(): int { return $this->categoryId; }
    public function setCategoryId(int $id): void { $this->categoryId = $id; }
    public function isAvailable(): bool { return $this->available; }
    public function setAvailable(bool $available): void { $this->available = $available; }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'authorId' => $this->authorId,
            'categoryId' => $this->categoryId,
            'available' => $this->available
        ];
    }

    public static function fromArray(array $data): self {
        return new self($data['id'], $data['title'], $data['authorId'], $data['categoryId'], $data['available'] ?? true);
    }
}
