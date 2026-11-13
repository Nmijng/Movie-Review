<?php
require_once 'config/db.php';
require_once 'controllers/auth_controller.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$authController = new AuthController($pdo);

// Simple routing logic
$action = isset($_GET['action']) ? $_GET['action'] : 'home';

switch ($action) {
    case 'home':
        require_once 'controllers/game_controller.php';
        $gameController = new GameController($pdo);
        $featured_movies = $gameController->getFeaturedGames(6);
        // Keep the six cards rating-led, but use Train to Busan as the home
        // cinema spotlight when it exists in the current catalogue.
        $home_hero_movie = null;
        foreach ($gameController->getFeaturedGames(100) as $catalogueMovie) {
            if (strcasecmp($catalogueMovie['title'], 'Train to Busan') === 0) {
                $home_hero_movie = $catalogueMovie;
                break;
            }
        }
        if ($home_hero_movie === null && !empty($featured_movies)) {
            $home_hero_movie = $featured_movies[0];
        }
        include 'templates/home.php';
        break;
    case 'login':
        if ($authController->isLoggedIn()) {
            header('Location: index.php?action=home');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $loginError = $authController->login($_POST);
            if (empty($loginError)) {
                header('Location: index.php?action=home');
                exit;
            }
        }
        include 'templates/login.php';
        break;
    case 'logout':
        $authController->logout();
        header('Location: index.php?action=home');
        exit;
        break;
    case 'register':
        if ($authController->isLoggedIn()) {
            header('Location: index.php?action=home');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $registerError = $authController->register($_POST);
            if (empty($registerError)) {
                header('Location: index.php?action=login');
                exit;
            }
        }
        include 'templates/register.php';
        break;
    case 'list':
        require_once 'controllers/movie_controller.php';
        $controller = new MovieController($pdo);
        $controller->listMovies();
        break;
    case 'add':
        require_once 'controllers/movie_controller.php';
        $controller = new MovieController($pdo);
        $controller->addMovie();
        break;
    case 'edit':
        require_once 'controllers/movie_controller.php';
        $controller = new MovieController($pdo);
        $controller->editMovie();
        break;
    case 'delete':
        require_once 'controllers/movie_controller.php';
        $controller = new MovieController($pdo);
        $controller->deleteMovie();
        break;
    case 'contact':
        require_once 'controllers/movie_controller.php';
        $controller = new MovieController($pdo);
        $controller->contact();
        break;
    case 'account':
        require_once 'controllers/auth_controller.php';
        require_once 'controllers/game_controller.php';
        $authController = new AuthController($pdo);
        $gameController = new GameController($pdo);
        if (!$authController->isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }
        $user = $authController->currentUser();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {
            $gameController->updateProfile($user['username'], $_POST['biography'] ?? '', $_POST['favorite_genres'] ?? '');
            header('Location: index.php?action=account&updated=1'); exit;
        }
        $dashboard = $gameController->getProfileDashboard($user['username']);
        include 'templates/account.php';
        break;
    case 'games':
        require_once 'controllers/game_controller.php';
        $gameController = new GameController($pdo);
        $result = $gameController->listGames(
            isset($_GET['search']) ? $_GET['search'] : '',
            isset($_GET['genre']) ? $_GET['genre'] : '',
            isset($_GET['platform']) ? $_GET['platform'] : '',
            isset($_GET['sort']) ? $_GET['sort'] : 'rating',
            isset($_GET['view']) ? $_GET['view'] : 'grid',
            isset($_GET['page']) ? $_GET['page'] : 1
        );
        include 'templates/game_list.php';
        break;
    case 'detail':
        require_once 'controllers/game_controller.php';
        require_once 'controllers/auth_controller.php';
        $gameController = new GameController($pdo);
        $authController = new AuthController($pdo);
        $detail = $gameController->getGameDetail(
            isset($_GET['id']) ? $_GET['id'] : 1,
            isset($_GET['sort']) ? $_GET['sort'] : 'recent'
        );
        if ($detail === null) {
            // Movie not found - show the movies list with an empty state instead of crashing
            require_once 'controllers/game_controller.php';
            $gameController = new GameController($pdo);
            $result = $gameController->listGames('', '', '', 'rating', 'grid', 1);
            include 'templates/game_list.php';
            break;
        }
        $game = $detail['game'];
        $allReviews = $detail['reviews'];
        $reviewPage = max(1, isset($_GET['reviewPage']) ? (int) $_GET['reviewPage'] : 1);
        $reviewsPerPage = 6;
        $totalReviewPages = max(1, (int) ceil(count($allReviews) / $reviewsPerPage));
        $reviewPage = min($reviewPage, $totalReviewPages);
        $reviews = array_slice($allReviews, ($reviewPage - 1) * $reviewsPerPage, $reviewsPerPage);
        $avg_rating = $detail['avg_rating'];
        $distribution = $detail['distribution'];
        $total_ratings = $detail['total_ratings'];
        $total_reviews = count($allReviews);
        $relatedGames = $gameController->getRelatedGames($game['game_id'], 6);
        $isFavorite = $authController->isLoggedIn() && $gameController->isFavorite($authController->currentUser()['username'], $game['game_id']);
        $currentUsername = $authController->isLoggedIn() ? $authController->currentUser()['username'] : '';
        $isWatchlisted = $currentUsername !== '' && $gameController->isInWatchlist($currentUsername, $game['game_id']);
        include 'templates/game_detail.php';
        break;
    case 'toggleFavorite':
        require_once 'controllers/game_controller.php';
        require_once 'controllers/auth_controller.php';
        $gameController = new GameController($pdo);
        $authController = new AuthController($pdo);
        $favoriteGameId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($authController->isLoggedIn() && $favoriteGameId > 0) {
            $gameController->toggleFavorite($authController->currentUser()['username'], $favoriteGameId);
            header('Location: index.php?action=detail&id=' . $favoriteGameId . '&favorite=1');
        } else {
            header('Location: index.php?action=login');
        }
        exit;
    case 'toggleWatchlist':
        require_once 'controllers/game_controller.php'; require_once 'controllers/auth_controller.php';
        $gameController = new GameController($pdo); $authController = new AuthController($pdo);
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($authController->isLoggedIn() && $id > 0) { $gameController->toggleWatchlist($authController->currentUser()['username'], $id); header('Location: index.php?action=detail&id=' . $id); }
        else { header('Location: index.php?action=login'); }
        exit;
    case 'toggleReviewLike':
        require_once 'controllers/game_controller.php'; require_once 'controllers/auth_controller.php';
        $gameController = new GameController($pdo); $authController = new AuthController($pdo);
        $reviewId = isset($_POST['review_id']) ? (int)$_POST['review_id'] : 0;
        $movieId = isset($_POST['movie_id']) ? (int)$_POST['movie_id'] : 0;
        if ($authController->isLoggedIn() && $reviewId > 0) { $gameController->toggleReviewLike($authController->currentUser()['username'], $reviewId); header('Location: index.php?action=detail&id=' . $movieId . '#reviews'); }
        else { header('Location: index.php?action=login'); }
        exit;
    case 'addReviewComment':
        require_once 'controllers/game_controller.php'; require_once 'controllers/auth_controller.php';
        $gameController = new GameController($pdo); $authController = new AuthController($pdo);
        $reviewId = isset($_POST['review_id']) ? (int)$_POST['review_id'] : 0;
        $movieId = isset($_POST['movie_id']) ? (int)$_POST['movie_id'] : 0;
        if ($authController->isLoggedIn() && $reviewId > 0) { $gameController->addReviewComment($authController->currentUser()['username'], $reviewId, $_POST['content'] ?? ''); header('Location: index.php?action=detail&id=' . $movieId . '#reviews'); }
        else { header('Location: index.php?action=login'); }
        exit;
    case 'discover':
        require_once 'controllers/game_controller.php';
        $gameController = new GameController($pdo);
        $discover = $gameController->discover();
        include 'templates/discover.php';
        break;
    case 'review':
        require_once 'controllers/game_controller.php';
        $gameController = new GameController($pdo);
        $gameId = isset($_GET['id']) ? (int)$_GET['id'] : 1;
        $editIndex = isset($_GET['edit']) ? (int)$_GET['edit'] : -1;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $saved = $gameController->saveReview($_POST, $gameId, $editIndex);
            if ($saved) {
                header('Location: index.php?action=detail&id=' . $gameId . '&saved=1');
                exit;
            }
            // Validation failed - errors are flashed in the session, redisplay the form
            $reviewRedirect = 'index.php?action=review&id=' . $gameId;
            if ($editIndex >= 0) { $reviewRedirect .= '&edit=' . $editIndex; }
            header('Location: ' . $reviewRedirect);
            exit;
        }
        $reviewGame = $gameController->getGame($gameId);
        if (!$reviewGame) {
            header('Location: index.php?action=games');
            exit;
        }
        $game = $reviewGame;
        $errors = isset($_SESSION['review_errors']) && is_array($_SESSION['review_errors']) ? $_SESSION['review_errors'] : array();
        unset($_SESSION['review_errors']);
        $old = isset($_SESSION['review_old']) && is_array($_SESSION['review_old']) ? $_SESSION['review_old'] : array();
        unset($_SESSION['review_old']);
        $old_title = isset($old['reviewTitle']) ? $old['reviewTitle'] : '';
        $old_content = isset($old['reviewContent']) ? $old['reviewContent'] : '';
        $old_rating = isset($old['reviewRating']) ? (int) $old['reviewRating'] : 0;
        $old_status = isset($old['reviewStatus']) ? $old['reviewStatus'] : 'Watched';
        if ($editIndex >= 0) {
            $storedReview = $gameController->getSubmittedReview($gameId, $editIndex);
            if ($storedReview) {
                $old_title = $storedReview['title'];
                $old_content = $storedReview['content'];
                $old_rating = (int) $storedReview['rating'];
                $old_status = $storedReview['status'];
            }
        }
        include 'templates/review_form.php';
        break;
    case 'acceptReview':
        require_once 'controllers/game_controller.php';
        require_once 'controllers/auth_controller.php';
        $gameController = new GameController($pdo);
        $authController = new AuthController($pdo);
        if (!$authController->isAdmin()) {
            header('Location: index.php?action=games');
            exit;
        }
        $gameId = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : (isset($_REQUEST['movie_id']) ? (int) $_REQUEST['movie_id'] : 0);
        $index = isset($_REQUEST['index']) ? (int) $_REQUEST['index'] : (isset($_REQUEST['review_id']) ? (int) $_REQUEST['review_id'] : -1);
        $from = isset($_REQUEST['from']) ? (string) $_REQUEST['from'] : '';
        $returnStatus = isset($_REQUEST['status']) ? trim((string) $_REQUEST['status']) : '';
        $returnQuery = isset($_REQUEST['q']) ? trim((string) $_REQUEST['q']) : '';
        $ok = $gameController->acceptReview($gameId, $index);
        if ($from === 'manage') {
            $params = array('action' => 'manageReviews');
            if (in_array($returnStatus, array('Pending', 'Accepted', 'Rejected'), true)) { $params['status'] = $returnStatus; }
            if ($returnQuery !== '') { $params['q'] = $returnQuery; }
            $params[$ok ? 'accepted' : 'error'] = '1';
            $redirect = 'index.php?' . http_build_query($params);
        } else {
            $redirect = 'index.php?action=detail&id=' . $gameId . ($ok ? '&accepted=1' : '&error=1');
        }
        header('Location: ' . $redirect);
        exit;
    case 'rejectReview':
        require_once 'controllers/game_controller.php';
        require_once 'controllers/auth_controller.php';
        $gameController = new GameController($pdo);
        $authController = new AuthController($pdo);
        if (!$authController->isAdmin()) {
            header('Location: index.php?action=games');
            exit;
        }
        $gameId = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : (isset($_REQUEST['movie_id']) ? (int) $_REQUEST['movie_id'] : 0);
        $index = isset($_REQUEST['index']) ? (int) $_REQUEST['index'] : (isset($_REQUEST['review_id']) ? (int) $_REQUEST['review_id'] : -1);
        $from = isset($_REQUEST['from']) ? (string) $_REQUEST['from'] : '';
        $returnStatus = isset($_REQUEST['status']) ? trim((string) $_REQUEST['status']) : '';
        $returnQuery = isset($_REQUEST['q']) ? trim((string) $_REQUEST['q']) : '';
        $ok = $gameController->rejectReview($gameId, $index);
        if ($from === 'manage') {
            $params = array('action' => 'manageReviews');
            if (in_array($returnStatus, array('Pending', 'Accepted', 'Rejected'), true)) { $params['status'] = $returnStatus; }
            if ($returnQuery !== '') { $params['q'] = $returnQuery; }
            $params[$ok ? 'rejected' : 'error'] = '1';
            $redirect = 'index.php?' . http_build_query($params);
        } else {
            $redirect = 'index.php?action=detail&id=' . $gameId . ($ok ? '&rejected=1' : '&error=1');
        }
        header('Location: ' . $redirect);
        exit;
    case 'deleteSubmittedReview':
        require_once 'controllers/game_controller.php';
        require_once 'controllers/auth_controller.php';
        $gameController = new GameController($pdo);
        $authController = new AuthController($pdo);
        if (!$authController->isAdmin()) {
            header('Location: index.php?action=games');
            exit;
        }
        $gameId = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : (isset($_REQUEST['movie_id']) ? (int) $_REQUEST['movie_id'] : 0);
        $index = isset($_REQUEST['index']) ? (int) $_REQUEST['index'] : (isset($_REQUEST['review_id']) ? (int) $_REQUEST['review_id'] : -1);
        $from = isset($_REQUEST['from']) ? (string) $_REQUEST['from'] : '';
        $returnStatus = isset($_REQUEST['status']) ? trim((string) $_REQUEST['status']) : '';
        $returnQuery = isset($_REQUEST['q']) ? trim((string) $_REQUEST['q']) : '';
        $ok = $gameController->deleteSubmittedReview($gameId, $index);
        if ($from === 'manage') {
            $params = array('action' => 'manageReviews');
            if (in_array($returnStatus, array('Pending', 'Accepted', 'Rejected'), true)) { $params['status'] = $returnStatus; }
            if ($returnQuery !== '') { $params['q'] = $returnQuery; }
            $params[$ok ? 'deleted' : 'error'] = '1';
            $redirect = 'index.php?' . http_build_query($params);
        } else {
            $redirect = 'index.php?action=detail&id=' . $gameId . ($ok ? '&deleted=1' : '&error=1');
        }
        header('Location: ' . $redirect);
        exit;
    case 'manageReviews':
        require_once 'controllers/game_controller.php';
        require_once 'controllers/auth_controller.php';
        $gameController = new GameController($pdo);
        $authController = new AuthController($pdo);
        if (!$authController->isAdmin()) {
            header('Location: index.php?action=games');
            exit;
        }
        $allReviews = $gameController->getAllSubmittedReviews();
        $moderationStats = $gameController->getReviewModerationStats();
        $moderationFlash = $gameController->consumeModerationFlash();
        include 'templates/manage_reviews.php';
        break;
    default:
        require_once 'controllers/movie_controller.php';
        $controller = new MovieController($pdo);
        $controller->listMovies();
        break;
}
?>
