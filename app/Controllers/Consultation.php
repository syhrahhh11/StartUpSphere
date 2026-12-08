<?php

namespace App\Controllers;

use App\Models\ConsultationModel;

class Consultation extends BaseController
{
    /*=========================================
    Consultation List
    =========================================*/
    public function index()
    {
        $model = new ConsultationModel();

        $userId = session()->get('id');

        $role = session()->get('role');

        $model
            ->select("
                consultations.*,
                startups.startup_name,
                mentor.fullname AS mentor_name,
                founder.fullname AS founder_name,
                payments.payment_method,
                payments.transaction_id,
                payments.amount
            ")
            ->join('startups','startups.id=consultations.startup_id')
            ->join('users mentor','mentor.id=consultations.mentor_id')
            ->join('users founder','founder.id=consultations.founder_id')
            ->join('payments','payments.consultation_id=consultations.id','left');

        if($role=="founder")
        {
            $model->where('consultations.founder_id',$userId);
        }
        elseif($role=="mentor")
        {
            $model->where('consultations.mentor_id',$userId);
        }

        $data['consultations']=$model
            ->orderBy('consultations.id','DESC')
            ->findAll();

        return view('consultations/index',$data);
    }

    /*=========================================
    Consultation Details
    =========================================*/
    public function view($id)
    {
        $model = new ConsultationModel();

        $data['consultation']=$model

            ->select("
                consultations.*,
                startups.startup_name,
                mentor.fullname AS mentor_name,
                founder.fullname AS founder_name,
                payments.transaction_id,
                payments.payment_method,
                payments.amount
            ")

            ->join('startups','startups.id=consultations.startup_id')

            ->join('users mentor','mentor.id=consultations.mentor_id')

            ->join('users founder','founder.id=consultations.founder_id')

            ->join('payments','payments.consultation_id=consultations.id','left')

            ->where('consultations.id',$id)

            ->first();

        if(!$data['consultation'])
        {
            return redirect()->to('/consultations');
        }

        return view('consultations/view',$data);
    }
}