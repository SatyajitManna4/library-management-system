<?php
namespace  App\Models;
use CodeIgniter\Model;
class LibraryModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';
    protected $useTimestamps = true;
    protected $updatedField = 'updated_at';
    protected $allowedFields = [
        'user_name',
        'user_email',
        'user_password',
        'created_at',
        'updated_at',
        'deleted_at',
        'role_id',
        'confirm_password'
    ];

}
