<?php

namespace App\Models;

use CodeIgniter\Model;

class BookSuggestionModel extends Model
{
    protected $table = 'book_suggestion';
    protected $primaryKey = 'book_id';
    // protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';

    protected $useTimestamps = true;
    protected $updatedField = 'updated_at';


    // protected $protectFields    = true;
    protected $allowedFields = [
        'book_name',
        'book_publisher',
        'book_language',
        'book_author',
        'book_suggestion',
        'book_status',
        'user_id',
        'created_at',
        'updated_at',
        'deleted_at',
        'reason',
    ];

}