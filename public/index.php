<?php
require __DIR__ . "/../src/Autoload.php";

use App\Services\LibraryService;

$service = new LibraryService(__DIR__ . "/../data");

$action = $_GET['action'] ?? 'home';

function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function headerHtml(){
echo '<!doctype html><html><head><meta charset="utf-8"><title>Bibliotech</title>
<style>
body{font-family: Arial, sans-serif; margin: 30px; }
nav a{ margin-right: 12px; }
table{ border-collapse: collapse; width: 100%; }
th, td{ border: 1px solid #ddd; padding: 8px; }
.badge{ padding: 2px 6px; border-radius: 4px; }
.badge.green{ background:#c8e6c9; }
.badge.red{ background:#ffcdd2; }
form{ margin: 12px 0; }
input, select{ padding:6px; margin-right:8px; }
button{ padding:6px 10px; }
</style></head><body>';
echo '<h1>📚 Bibliotech</h1>';
echo '<nav>
<a href="?action=home">Inicio</a>
<a href="?action=list_books">Libros</a>
<a href="?action=new_book">Agregar libro</a>
<a href="?action=authors">Autores</a>
<a href="?action=categories">Categorías</a>
<a href="?action=loans">Préstamos</a>
</nav><hr/>';
}

function footerHtml(){ echo '</body></html>'; }

headerHtml();

switch ($action) {
    case 'home':
        echo '<p>Bienvenido al sistema de gestión de biblioteca <strong>Bibliotech</strong>.</p>';
        echo '<p>Use el menú para gestionar libros, autores, categorías y préstamos.</p>';
        break;

    case 'authors':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            if ($name) {
                $service->addAuthor($name);
                echo '<p>Autor agregado.</p>';
            }
        }
        echo '<h2>Autores</h2>';
        echo '<form method="post"><input name="name" placeholder="Nombre del autor"><button>Agregar autor</button></form>';
        $authors = $service->listAuthors();
        if ($authors){
            echo '<ul>';
            foreach($authors as $a){
                echo '<li>'.h($a['name']).' (ID '.(int)$a['id'].')</li>';
            }
            echo '</ul>';
        } else echo '<p>No hay autores.</p>';
        break;

    case 'categories':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            if ($name) {
                $service->addCategory($name);
                echo '<p>Categoría agregada.</p>';
            }
        }
        echo '<h2>Categorías</h2>';
        echo '<form method="post"><input name="name" placeholder="Nombre de la categoría"><button>Agregar categoría</button></form>';
        $cats = $service->listCategories();
        if ($cats){
            echo '<ul>';
            foreach($cats as $c){
                echo '<li>'.h($c['name']).' (ID '.(int)$c['id'].')</li>';
            }
            echo '</ul>';
        } else echo '<p>No hay categorías.</p>';
        break;

    case 'list_books':
        $q = trim($_GET['q'] ?? '');
        $authorId = isset($_GET['author']) && $_GET['author'] !== '' ? (int)$_GET['author'] : null;
        $categoryId = isset($_GET['category']) && $_GET['category'] !== '' ? (int)$_GET['category'] : null;
        $books = $service->searchBooks($q ?: null, $authorId, $categoryId);

        echo '<h2>Libros</h2>';
        echo '<form method="get"><input type="hidden" name="action" value="list_books">';
        echo '<input name="q" value="'.h($q).'" placeholder="Buscar por título">';
        echo '<select name="author"><option value="">Autor</option>';
        foreach($service->listAuthors() as $a){
            $sel = ($authorId === (int)$a['id']) ? 'selected' : '';
            echo '<option value="'.(int)$a['id'].'" '.$sel.'>'.h($a['name']).'</option>';
        }
        echo '</select>';
        echo '<select name="category"><option value="">Categoría</option>';
        foreach($service->listCategories() as $c){
            $sel = ($categoryId === (int)$c['id']) ? 'selected' : '';
            echo '<option value="'.(int)$c['id'].'" '.$sel.'>'.h($c['name']).'</option>';
        }
        echo '</select>';
        echo '<button>Buscar</button></form>';

        if ($books){
            echo '<table><tr><th>ID</th><th>Título</th><th>Autor</th><th>Categoría</th><th>Estado</th><th>Acciones</th></tr>';
            $authors = array_column($service->listAuthors(), 'name', 'id');
            $cats = array_column($service->listCategories(), 'name', 'id');
            foreach($books as $b){
                $state = $b['available'] ? '<span class="badge green">Disponible</span>' : '<span class="badge red">Prestado</span>';
                echo '<tr>';
                echo '<td>'.(int)$b['id'].'</td>';
                echo '<td>'.h($b['title']).'</td>';
                echo '<td>'.h($authors[$b['authorId']] ?? 'N/D').'</td>';
                echo '<td>'.h($cats[$b['categoryId']] ?? 'N/D').'</td>';
                echo '<td>'.$state.'</td>';
                echo '<td>
                        <a href="?action=edit_book&id='.(int)$b['id'].'">Editar</a> | 
                        <a href="?action=delete_book&id='.(int)$b['id'].'" onclick="return confirm(\'¿Eliminar?\')">Eliminar</a> | '.
                        ($b['available'] ? '<a href="?action=loan_form&id='.(int)$b['id'].'">Prestar</a>' : '<a href="?action=return_book&id='.(int)$b['id'].'">Devolver</a>')
                      .'</td>';
                echo '</tr>';
            }
            echo '</table>';
        } else echo '<p>No hay resultados.</p>';
        break;

    case 'new_book':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $author = (int)($_POST['author'] ?? 0);
            $category = (int)($_POST['category'] ?? 0);
            if ($title && $author && $category) {
                $service->addBook($title, $author, $category);
                header('Location: ?action=list_books');
                exit;
            } else echo '<p>Complete todos los campos.</p>';
        }
        echo '<h2>Agregar libro</h2>';
        echo '<form method="post">';
        echo '<input name="title" placeholder="Título"> ';
        echo '<select name="author"><option value="0">Autor</option>';
        foreach($service->listAuthors() as $a){ echo '<option value="'.(int)$a['id'].'">'.h($a['name']).'</option>'; }
        echo '</select> ';
        echo '<select name="category"><option value="0">Categoría</option>';
        foreach($service->listCategories() as $c){ echo '<option value="'.(int)$c['id'].'">'.h($c['name']).'</option>'; }
        echo '</select> ';
        echo '<button>Guardar</button></form>';
        break;

    case 'edit_book':
        $id = (int)($_GET['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $author = (int)($_POST['author'] ?? 0);
            $category = (int)($_POST['category'] ?? 0);
            if ($service->editBook($id, $title, $author, $category)) {
                header('Location: ?action=list_books');
                exit;
            } else echo '<p>No se pudo actualizar.</p>';
        }
        $book = null;
        foreach($service->listBooks() as $b){ if ($b['id'] === $id) { $book = $b; break; } }
        if (!$book){ echo '<p>Libro no encontrado.</p>'; break; }
        echo '<h2>Editar libro</h2>';
        echo '<form method="post">';
        echo '<input name="title" value="'.h($book['title']).'"> ';
        echo '<select name="author">';
        foreach($service->listAuthors() as $a){ $sel = $book['authorId']==$a['id']?'selected':''; echo '<option value="'.(int)$a['id'].'" '.$sel.'>'.h($a['name']).'</option>'; }
        echo '</select> ';
        echo '<select name="category">';
        foreach($service->listCategories() as $c){ $sel = $book['categoryId']==$c['id']?'selected':''; echo '<option value="'.(int)$c['id'].'" '.$sel.'>'.h($c['name']).'</option>'; }
        echo '</select> ';
        echo '<button>Actualizar</button></form>';
        break;

    case 'delete_book':
        $id = (int)($_GET['id'] ?? 0);
        $service->deleteBook($id);
        header('Location: ?action=list_books');
        exit;

    case 'loan_form':
        $id = (int)($_GET['id'] ?? 0);
        echo '<h2>Solicitar préstamo</h2>';
        echo '<form method="post" action="?action=loan_book">';
        echo '<input type="hidden" name="bookId" value="'.$id.'">';
        echo '<input name="userName" placeholder="Nombre del usuario"> ';
        echo '<button>Prestar</button></form>';
        break;

    case 'loan_book':
        $bookId = (int)($_POST['bookId'] ?? 0);
        $userName = trim($_POST['userName'] ?? '');
        if ($bookId && $userName && $service->loanBook($bookId, $userName)) {
            echo '<p>Préstamo realizado.</p><p><a href="?action=list_books">Volver</a></p>';
        } else {
            echo '<p>No se pudo realizar el préstamo (¿libro no disponible?).</p><p><a href="?action=list_books">Volver</a></p>';
        }
        break;

    case 'return_book':
        $bookId = (int)($_GET['id'] ?? 0);
        if ($service->returnBook($bookId)) {
            echo '<p>Libro devuelto.</p>';
        } else echo '<p>No se pudo devolver.</p>';
        echo '<p><a href="?action=list_books">Volver</a></p>';
        break;

    case 'loans':
        echo '<h2>Préstamos</h2>';
        $loans = $service->listLoans();
        if ($loans){
            echo '<table><tr><th>ID</th><th>Libro</th><th>Usuario</th><th>Fecha préstamo</th><th>Fecha devolución</th></tr>';
            $books = array_column($service->listBooks(), 'title', 'id');
            foreach($loans as $l){
                echo '<tr>';
                echo '<td>'.(int)$l['id'].'</td>';
                echo '<td>'.h($books[$l['bookId']] ?? 'N/D').'</td>';
                echo '<td>'.h($l['userName']).'</td>';
                echo '<td>'.h($l['dateBorrowed']).'</td>';
                echo '<td>'.h($l['dateReturned'] ?? '-').'</td>';
                echo '</tr>';
            }
            echo '</table>';
        } else {
            echo '<p>No hay préstamos registrados.</p>';
        }
        break;

    default:
        echo '<p>Acción no encontrada.</p>';
}

footerHtml();
