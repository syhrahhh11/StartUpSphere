<?php

namespace App\Controllers;

use App\Models\ConsultationModel;

class AdminConsultation extends BaseController
{
    public function index()
    {
        $model = new ConsultationModel();

        $data['consultations'] = $model

            ->select("
                consultations.*,
                startups.startup_name,
                founder.fullname AS founder_name,
                mentor.fullname AS mentor_name
            ")

            ->join(
                'startups',
                'startups.id = consultations.startup_id'
            )

            ->join(
                'users founder',
                'founder.id = consultations.founder_id'
            )

            ->join(
                'users mentor',
                'mentor.id = consultations.mentor_id'
            )

            ->orderBy(
                'consultations.id',
                'DESC'
            )

            ->findAll();

        return view(
            'admin/consultations/index',
            $data
        );
    }
}