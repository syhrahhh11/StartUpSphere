<?php

namespace App\Models;

use CodeIgniter\Model;

class MentorPricingModel extends Model
{
    protected $table = 'mentor_pricing';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [

        'mentor_id',

        'specialization',

        'qualification',

        'years_experience',

        'availability',

        'profile_description'

    ];

    protected $useTimestamps = true;
}