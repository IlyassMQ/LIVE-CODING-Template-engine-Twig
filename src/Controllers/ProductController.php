<?php
namespace App\Controllers;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use PDO;
use App\Database\Database;

class ProductController {

    private PDO $pdo;

    public function __construct(){
        $db = new Database();
        $this->pdo = $db->connect();
    }

    public function getAll(){


        $stmt = $this->pdo->query("SELECT name, stock FROM products");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $loader = new FilesystemLoader(__DIR__ . '/../../views') ;

        $twig = new Environment($loader);

        echo $twig->render('product/product.html.twig', [
            'products' => $products
        ]);

            
        }

}