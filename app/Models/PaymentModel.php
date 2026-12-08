<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table='payments';

    protected $primaryKey='id';

    protected $returnType='array';

    protected $allowedFields=[

        'consultation_id',

        'transaction_id',

        'payment_method',

        'amount',

        'platform_fee',

        'mentor_income',

        'status'

    ];

    protected $useTimestamps = true;

    protected $createdField = 'created_at';

    protected $updatedField = 'updated_at';
}