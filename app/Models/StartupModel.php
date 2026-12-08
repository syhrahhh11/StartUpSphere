<?php

namespace App\Models;

use CodeIgniter\Model;

class StartupModel extends Model
{
    protected $table = 'startups';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
    'user_id',
    'startup_name',
    'startup_logo',
    'category',
    'stage',
    'team_size',
    'description',
    'status'
    ];
}
?>
