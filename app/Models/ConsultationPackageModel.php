<?php

namespace App\Models;

use CodeIgniter\Model;

class ConsultationPackageModel extends Model
{
    protected $table = 'consultation_packages';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [

        'mentor_id',

        'package_name',

        'duration',

        'price',

        'description'

    ];

    protected $useTimestamps = false;
}