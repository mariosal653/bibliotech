<?php
namespace App\Entities;

class Loan {
    private int $id;
    private int $bookId;
    private string $userName;
    private string $dateBorrowed;
    private ?string $dateReturned;

    public function __construct(int $id, int $bookId, string $userName, string $dateBorrowed, ?string $dateReturned = null) {
        $this->id = $id;
        $this->bookId = $bookId;
        $this->userName = $userName;
        $this->dateBorrowed = $dateBorrowed;
        $this->dateReturned = $dateReturned;
    }

    public function getId(): int { return $this->id; }
    public function getBookId(): int { return $this->bookId; }
    public function getUserName(): string { return $this->userName; }
    public function getDateBorrowed(): string { return $this->dateBorrowed; }
    public function getDateReturned(): ?string { return $this->dateReturned; }
    public function setDateReturned(?string $date): void { $this->dateReturned = $date; }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'bookId' => $this->bookId,
            'userName' => $this->userName,
            'dateBorrowed' => $this->dateBorrowed,
            'dateReturned' => $this->dateReturned
        ];
    }

    public static function fromArray(array $data): self {
        return new self($data['id'], $data['bookId'], $data['userName'], $data['dateBorrowed'], $data['dateReturned'] ?? null);
    }
}
