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
}