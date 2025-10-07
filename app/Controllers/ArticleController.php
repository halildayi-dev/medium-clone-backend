<?php
require_once __DIR__ . '/../Models/Article.php';

class ArticleController
{
    private $articleModel;

    public function __construct()
    {
        $this->articleModel = new Article();
    }

    // Create new article
    public function create($userId, $title, $content)
    {
        // Check if any value is empty
        if (empty($title) || empty($content)) {
            return ['success' => false, 'message' => 'All fields are required!'];
        }

        // Generate slug from title
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

        $result = $this->articleModel->create($userId, $title, $slug, $content);

        if ($result['success']) {
            return [
                'success' => true,
                'message' => 'Article created successfully!'
            ];
        }

        return [
            'success' => false,
            'message' => $result['message'] ?? 'Error occurred while creating article.'
        ];
    }

    // Update an article
    public function update($id, $userId, $title, $content)
    {
        $success = $this->articleModel->update($id,  $userId, $title, $content);

        if ($success) {
            return [
                'success' => true,
                'message' => 'Article updated successfully!'
            ];
        }

        return [
            'success' => false,
            'message' => 'You are not allowed to update this article or error occurred.'
        ];
    }

    // Delete an article
    public function delete($id, $userId)
    {
        $success = $this->articleModel->delete($id, $userId);

        if ($success) {
            return [
                'success' => true,
                'message' => 'Article deleted successfully!'
            ];
        }

        return [
            'success' => false,
            'message' => 'You are not allowed to delete this article or error occurred.'
        ];
    }

    // Get all articles
    public function getAll()
    {
        $articles = $this->articleModel->getAll();

        return [
            'success' => true,
            'articles' => $articles
        ];
    }

    // Get articles by user
    public function getByUser($userId)
    {
        $articles = $this->articleModel->getByUser($userId);

        return [
            'success' => true,
            'articles' => $articles
        ];
    }

    public function search($title)
    {
        $articles = $this->articleModel->searchByTitle($title);
        return [
            'success' => true,
            'articles' => $articles
        ];
    }
}
