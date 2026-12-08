<?php

namespace App\Models;

use CodeIgniter\Model;

class ConsultationModel extends Model
{
    protected $table='consultations';

    protected $primaryKey='id';

    protected $returnType='array';

    protected $allowedFields=[

        'mentor_request_id',

        'startup_id',

        'founder_id',

        'mentor_id',

        'consultation_fee',

        'duration',

        'total_price',

        'status',

        'meeting_date',

        'meeting_time',

        'meeting_link'

    ];

    protected $useTimestamps = true;

    protected $createdField = 'created_at';

    protected $updatedField = 'updated_at';
}