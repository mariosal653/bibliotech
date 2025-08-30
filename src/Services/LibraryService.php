<?php
namespace App\Services;

use App\Repositories\JsonStorage;
use App\Entities\{Book, Author, Category, Loan};

class LibraryService {
    private JsonStorage $books;
    private JsonStorage $authors;
    private JsonStorage $categories;
    private JsonStorage $loans;

    public function __construct(string $dataDir) {
        $this->books = new JsonStorage($dataDir . "/books.json");
        $this->authors = new JsonStorage($dataDir . "/authors.json");
        $this->categories = new JsonStorage($dataDir . "/categories.json");
        $this->loans = new JsonStorage($dataDir . "/loans.json");
    }

    // ----- Authors -----
    public function addAuthor(string $name): int {
        $all = $this->authors->all();
        $id = $this->authors->nextId();
        $author = (new Author($id, $name))->toArray();
        $all[] = $author;
        $this->authors->saveAll($all);
        return $id;
    }

    public function listAuthors(): array { return $this->authors->all(); }

    // ----- Categories -----
    public function addCategory(string $name): int {
        $all = $this->categories->all();
        $id = $this->categories->nextId();
        $cat = (new Category($id, $name))->toArray();
        $all[] = $cat;
        $this->categories->saveAll($all);
        return $id;
    }

    public function listCategories(): array { return $this->categories->all(); }

    // ----- Books CRUD -----
    public function addBook(string $title, int $authorId, int $categoryId): int {
        $all = $this->books->all();
        $id = $this->books->nextId();
        $book = (new Book($id, $title, $authorId, $categoryId, true))->toArray();
        $all[] = $book;
        $this->books->saveAll($all);
        return $id;
    }

    public function editBook(int $id, string $title, int $authorId, int $categoryId): bool {
        $all = $this->books->all();
        $found = false;
        foreach ($all as &$b) {
            if ($b['id'] === $id) {
                $b['title'] = $title;
                $b['authorId'] = $authorId;
                $b['categoryId'] = $categoryId;
                $found = true;
                break;
            }
        }
        if ($found) $this->books->saveAll($all);
        return $found;
    }

    public function deleteBook(int $id): bool {
        $all = $this->books->all();
        $new = array_filter($all, fn($b) => $b['id'] !== $id);
        $changed = count($new) !== count($all);
        if ($changed) $this->books->saveAll(array_values($new));
        return $changed;
    }

    public function listBooks(): array { return $this->books->all(); }

    public function searchBooks(?string $title = null, ?int $authorId = null, ?int $categoryId = null): array {
        $title = $title ? mb_strtolower($title) : null;
        $books = $this->books->all();
        return array_values(array_filter($books, function($b) use ($title, $authorId, $categoryId) {
            $ok = true;
            if ($title !== null) $ok = $ok && (strpos(mb_strtolower($b['title']), $title) !== false);
            if ($authorId !== null) $ok = $ok && ($b['authorId'] == $authorId);
            if ($categoryId !== null) $ok = $ok && ($b['categoryId'] == $categoryId);
            return $ok;
        }));
    }

    // ----- Loans -----
    public function loanBook(int $bookId, string $userName): bool {
        $books = $this->books->all();
        foreach ($books as &$b) {
            if ($b['id'] === $bookId && $b['available']) {
                $b['available'] = false;
                $this->books->saveAll($books);
                $loans = $this->loans->all();
                $loanId = $this->loans->nextId();
                $loan = (new Loan($loanId, $bookId, $userName, date('Y-m-d'), null))->toArray();
                $loans[] = $loan;
                $this->loans->saveAll($loans);
                return true;
            }
        }
        return false;
    }

    public function returnBook(int $bookId): bool {
        $books = $this->books->all();
        $updated = false;
        foreach ($books as &$b) {
            if ($b['id'] === $bookId && $b['available'] === false) {
                $b['available'] = true;
                $updated = true;
                break;
            }
        }
        if (!$updated) return false;
        $this->books->saveAll($books);

        $loans = $this->loans->all();
        foreach ($loans as &$l) {
            if ($l['bookId'] === $bookId && $l['dateReturned'] === null) {
                $l['dateReturned'] = date('Y-m-d');
                break;
            }
        }
        $this->loans->saveAll($loans);
        return true;
    }

    public function listLoans(): array { return $this->loans->all(); }
}
