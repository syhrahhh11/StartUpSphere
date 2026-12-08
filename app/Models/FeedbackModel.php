<?php

namespace App\Models;

use CodeIgniter\Model;

class FeedbackModel extends Model
{
    protected $table = 'feedback';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [

        'consultation_id',

        'startup_id',

        'mentor_id',

        'user_id',

        'rating',

        'comment',

        'feedback_for'

    ];

    protected $useTimestamps = false;
}