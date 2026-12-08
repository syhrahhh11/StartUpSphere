<?php

namespace App\Models;

use CodeIgniter\Model;

class MentorRequestModel extends Model
{
    protected $table = 'mentor_requests';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [

    'user_id',

    'startup_id',

    'mentor_id',

    'message',

    'status',

    'payment_status',

    'amount'

    ];

}