<?php 
/**
 * Contrôleur de la partie admin.
 */
 
class AdminController {

    /**
     * Affiche la page d'administration.
     * @return void
     */
    public function showAdmin() : void
    {
        // On vérifie que l'utilisateur est connecté.
        $this->checkIfUserIsConnected();

        // On récupère les articles.
        $articleManager = new ArticleManager();
        $articles = $articleManager->getAllArticles();

        // On affiche la page d'administration.
        $view = new View("Administration");
        $view->render("admin", [
            'articles' => $articles
        ]);
    }

// ===== DÉBUT DE CODE MODIFIÉ / AJOUTÉ PAR L'ÉTUDIANT =====

    /**
     * Affiche la page de monitoring.
     * @return void
     */
    public function showMonitoring() : void
    {
        $this->checkIfUserIsConnected();

        $sort = Utils::request("sort", "title");
        $order = Utils::request("order", "asc");

        $articleManager = new ArticleManager();
        $rows = $articleManager->getMonitoringRows();

        // Tri en PHP (sans librairie).
        $allowedSort = ["title", "views", "comments", "date"];
        if (!in_array($sort, $allowedSort, true)) {
            $sort = "title";
        }
        $order = ($order === "desc") ? "desc" : "asc";

        usort($rows, function ($a, $b) use ($sort, $order) {
            $valueA = null;
            $valueB = null;

            switch ($sort) {
                case "views":
                    $valueA = (int)$a["views"];
                    $valueB = (int)$b["views"];
                    break;
                case "comments":
                    $valueA = (int)$a["comment_count"];
                    $valueB = (int)$b["comment_count"];
                    break;
                case "date":
                    $valueA = strtotime($a["date_creation"]);
                    $valueB = strtotime($b["date_creation"]);
                    break;
                case "title":
                default:
                    $valueA = mb_strtolower($a["title"]);
                    $valueB = mb_strtolower($b["title"]);
            }

            if ($valueA === $valueB) {
                return 0;
            }

            $result = ($valueA < $valueB) ? -1 : 1;
            return ($order === "asc") ? $result : -$result;
        });

        $view = new View("Monitoring");
        $view->render("monitoring", [
            "rows" => $rows,
            "sort" => $sort,
            "order" => $order
        ]);
    }

// ===== FIN DE CODE MODIFIÉ PAR L'ÉTUDIANT =====
    /**
     * Vérifie que l'utilisateur est connecté.
     * @return void
     */
    private function checkIfUserIsConnected() : void
    {
        // On vérifie que l'utilisateur est connecté.
        if (!isset($_SESSION['user'])) {
            Utils::redirect("connectionForm");
        }
    }

    /**
     * Affichage du formulaire de connexion.
     * @return void
     */
    public function displayConnectionForm() : void 
    {
        $view = new View("Connexion");
        $view->render("connectionForm");
    }

    /**
     * Connexion de l'utilisateur.
     * @return void
     */
    public function connectUser() : void 
    {
        // On récupère les données du formulaire.
        $login = Utils::request("login");
        $password = Utils::request("password");

        // On vérifie que les données sont valides.
        if (empty($login) || empty($password)) {
            throw new Exception("Tous les champs sont obligatoires. 1");
        }

        // On vérifie que l'utilisateur existe.
        $userManager = new UserManager();
        $user = $userManager->getUserByLogin($login);
        if (!$user) {
            throw new Exception("L'utilisateur demandé n'existe pas.");
        }

        // On vérifie que le mot de passe est correct.
        if (!password_verify($password, $user->getPassword())) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            throw new Exception("Le mot de passe est incorrect : $hash");
        }

        // On connecte l'utilisateur.
        $_SESSION['user'] = $user;
        $_SESSION['idUser'] = $user->getId();

        // On redirige vers la page d'administration.
        Utils::redirect("admin");
    }

    /**
     * Déconnexion de l'utilisateur.
     * @return void
     */
    public function disconnectUser() : void 
    {
        // On déconnecte l'utilisateur.
        unset($_SESSION['user']);

        // On redirige vers la page d'accueil.
        Utils::redirect("home");
    }

    /**
     * Affichage du formulaire d'ajout d'un article.
     * @return void
     */
    public function showUpdateArticleForm() : void 
    {
        $this->checkIfUserIsConnected();

        // On récupère l'id de l'article s'il existe.
        $id = Utils::request("id", -1);

        // On récupère l'article associé.
        $articleManager = new ArticleManager();
        $article = $articleManager->getArticleById($id);

        // Si l'article n'existe pas, on en crée un vide. 
        if (!$article) {
            $article = new Article();
        }

        // On affiche la page de modification de l'article.
        $view = new View("Edition d'un article");
        $view->render("updateArticleForm", [
            'article' => $article
        ]);
    }

    /**
     * Ajout et modification d'un article. 
     * On sait si un article est ajouté car l'id vaut -1.
     * @return void
     */
    public function updateArticle() : void 
    {
        $this->checkIfUserIsConnected();

        // On récupère les données du formulaire.
        $id = Utils::request("id", -1);
        $title = Utils::request("title");
        $content = Utils::request("content");

        // On vérifie que les données sont valides.
        if (empty($title) || empty($content)) {
            throw new Exception("Tous les champs sont obligatoires. 2");
        }

        // On crée l'objet Article.
        $article = new Article([
            'id' => $id, // Si l'id vaut -1, l'article sera ajouté. Sinon, il sera modifié.
            'title' => $title,
            'content' => $content,
            'id_user' => $_SESSION['idUser']
        ]);

        // On ajoute l'article.
        $articleManager = new ArticleManager();
        $articleManager->addOrUpdateArticle($article);

        // On redirige vers la page d'administration.
        Utils::redirect("admin");
    }


    /**
     * Suppression d'un article.
     * @return void
     */
    public function deleteArticle() : void
    {
        $this->checkIfUserIsConnected();

        $id = Utils::request("id", -1);

        // On supprime l'article.
        $articleManager = new ArticleManager();
        $articleManager->deleteArticle($id);
       
        // On redirige vers la page d'administration.
        Utils::redirect("admin");
    }


public function showCommentsAdmin(): void
{
    // ===== DÉBUT DE CODE MODIFIÉ / AJOUTÉ PAR L'ÉTUDIANT =====
    // Page d'administration dédiée à la gestion des commentaires :
    // - liste de tous les commentaires (avec article associé)
    // - suppression possible via action deleteComment
    // Cette page est réservée à l'utilisateur connecté (admin).

    $this->checkIfUserIsConnected();

    $commentManager = new CommentManager();
    $comments = $commentManager->getAllCommentsWithArticle();

    $view = new View('Commentaires');
            $view->render('adminComments', [
                'comments' => $comments
            ]);
// ===== FIN DE CODE MODIFIÉ PAR L'ÉTUDIANT =====
}

}
