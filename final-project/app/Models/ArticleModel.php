<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table         = 'articles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['title', 'category', 'author', 'excerpt', 'content'];

    protected $validationRules = [
        'title'    => 'required|max_length[150]',
        'category' => 'required|max_length[80]',
        'author'   => 'required|max_length[80]',
        'excerpt'  => 'required|max_length[300]',
        'content'  => 'required',
    ];

    // Default categories plus any new ones already used in the database
    public function getCategories()
    {
        $categories = ['AI', 'Space', 'Cybersecurity', 'Gadgets'];

        $rows = $this->db->query('SELECT DISTINCT category FROM articles ORDER BY category')->getResultArray();
        foreach ($rows as $row) {
            if (! in_array($row['category'], $categories)) {
                $categories[] = $row['category'];
            }
        }

        return $categories;
    }
}
