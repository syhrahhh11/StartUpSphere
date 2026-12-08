<?php

namespace App\Models;

use CodeIgniter\Model;

class RatingModel extends Model
{
    protected $table='ratings';

    protected $primaryKey='id';

    protected $returnType='array';

    protected $allowedFields=[

        'consultation_id',

        'mentor_id',

        'founder_id',

        'rating',

        'review'

    ];

    protected $useTimestamps=true;

    protected $createdField='created_at';
}