<?php

class Model_Search extends Model
{
    public $db;

    public function __construct()
    {
        try {
            $this->db = new PDO('pgsql:host=db;port=5432;dbname=project_output', 'postgres', 'postgres');
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Ошибка подключения к базе: " . $e->getMessage());
        }
    }

    public function get_data($query = null)
    {
        if (!$query) return [];

        $sql = "SELECT title, 
                       ts_headline('russian', content, q) as content 
                FROM documents, plainto_tsquery('russian', :search_query) q 
                WHERE search_vector @@ q 
                ORDER BY ts_rank(search_vector, q) DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['search_query' => $query]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add_document($title, $content)
    {
        $sql = "INSERT INTO documents (title, content) VALUES (:title, :content)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'title' => $title,
            'content' => $content
        ]);
    }
}