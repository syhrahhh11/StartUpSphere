<?php

namespace App\Controllers;

use App\Models\PaymentModel;

class Revenue extends BaseController
{
    public function index()
    {
        $paymentModel = new PaymentModel();

        $data['payments'] = $paymentModel
            ->orderBy('id','DESC')
            ->findAll();

        $data['totalRevenue'] = $paymentModel
            ->selectSum('amount')
            ->where('status','Paid')
            ->first()['amount'] ?? 0;

        $data['platformRevenue'] = $paymentModel
            ->selectSum('platform_fee')
            ->where('status','Paid')
            ->first()['platform_fee'] ?? 0;

        $data['mentorRevenue'] = $paymentModel
            ->selectSum('mentor_income')
            ->where('status','Paid')
            ->first()['mentor_income'] ?? 0;

        $data['totalTransaction'] = $paymentModel
            ->where('status','Paid')
            ->countAllResults();

        return view('revenue/index',$data);
    }
}