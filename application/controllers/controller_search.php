<?php

class Controller_Search extends Controller
{
    function __construct()
    {
        $this->model = new Model_Search();
        $this->view = new View();
    }

    function action_index()
    {
        // Получаем поисковый запрос из URL (например, /search?q=указатели)
        $query = $_GET['q'] ?? null;
        
        // Получаем данные из модели
        $data = $this->model->get_data($query);

        // Рендерим страницу search_view.php, используя общий шаблон template_view.php
        $this->view->generate('search_view.php', 'template_view.php', [
            'results' => $data,
            'query' => $query
        ]);
    }

    function action_add()
    {
        $data = [];

        // Если метод запроса POST — значит, пользователь отправил форму
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';

            if (!empty($title) && !empty($content)) {
                $this->model->add_document($title, $content);
                // После добавления перенаправляем пользователя на страницу поиска
                header('Location: /search/add');
                exit;
            } else {
                $data['error'] = "Заполните все поля!";
            }
        }

        // Показываем страницу с формой добавления
        $this->view->generate('add_document_view.php', 'template_view.php', $data);
    }
}