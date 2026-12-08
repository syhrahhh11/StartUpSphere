<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\ConsultationModel;
use App\Models\MentorRequestModel;
use App\Libraries\NotificationService;

class Payment extends BaseController
{
    /*=========================================
    Checkout
    =========================================*/
    public function checkout($id)
    {
        $requestModel = new MentorRequestModel();

        $data['request'] = $requestModel

            ->select("
                mentor_requests.*,
                startups.startup_name,
                mentor.fullname AS mentor_name,
                founder.fullname AS founder_name,
                mentor_pricing.consultation_fee
            ")

            ->join('startups','startups.id=mentor_requests.startup_id')

            ->join('users mentor','mentor.id=mentor_requests.mentor_id')

            ->join('users founder','founder.id=mentor_requests.user_id')

            ->join(
                'mentor_pricing',
                'mentor_pricing.mentor_id=mentor_requests.mentor_id',
                'left'
            )

            ->where('mentor_requests.id',$id)

            ->first();

        if(!$data['request'])
        {
            return redirect()

                ->to('/mentor-request')

                ->with('error','Mentor request not found.');
        }

        return view('payments/checkout',$data);
    }

    /*=========================================
    Process Payment
    =========================================*/
    public function process($id)
    {
        $mentorRequestModel = new MentorRequestModel();
        $consultationModel  = new ConsultationModel();
        $paymentModel       = new PaymentModel();

        $request = $mentorRequestModel->find($id);

        if (!$request) {
            return redirect()->to('/mentor-request');
        }

        $amount  = (float)$this->request->getPost('amount');
        $package = $this->request->getPost('package');
        $method  = $this->request->getPost('payment_method');

        switch ($package) {
            case "Basic":
                $duration = 30;
                break;

            case "Standard":
                $duration = 60;
                break;

            default:
                $duration = 120;
                break;
        }

        // ======================================
        // Calculate Revenue
        // ======================================

        $platformFee = round($amount * 0.20, 2);
        $mentorIncome = round($amount - $platformFee, 2);

        // ======================================
        // Create Consultation After Payment
        // ======================================

        $consultationModel->insert([

            'mentor_request_id' => $id,

            'startup_id' => $request['startup_id'],

            'founder_id' => $request['user_id'],

            'mentor_id' => $request['mentor_id'],

            'consultation_fee' => $amount,

            'duration' => $duration,

            'total_price' => $amount,

            'status' => 'Paid'

        ]);

        $consultationId = $consultationModel->getInsertID();

        // ======================================
        // Save Payment
        // ======================================

        $paymentModel->insert([

            'consultation_id' => $consultationId,

            'transaction_id' => 'TXN' . date('YmdHis') . rand(1000,9999),

            'payment_method' => $method,

            'amount' => $amount,

            'platform_fee' => $platformFee,

            'mentor_income' => $mentorIncome,

            'status' => 'Paid'

        ]);

        // ======================================
        // Update Mentor Request
        // ======================================

        $mentorRequestModel->update($id,[

            'payment_status'=>'Paid',

            'amount'=>$amount

        ]);

        // Founder notification
        NotificationService::create(

            $request['user_id'],

            'Payment Successful',

            'Your payment has been received successfully. Your mentor can now schedule the consultation session.',

            'success',

            $consultationId

        );

        // Mentor notification
        NotificationService::create(

            $request['mentor_id'],

            'Payment Received',

            'The founder has completed the payment. You may now schedule the consultation session.',

            'success',

            $consultationId

        );

        return redirect()

            ->to('/payments/success/'.$consultationId)

            ->with('success','Payment completed successfully.');

    }

    /*=========================================
    Payment Success
    =========================================*/
    public function success($id)
    {
        $consultationModel = new ConsultationModel();
        $paymentModel = new PaymentModel();

        $data['consultation'] = $consultationModel->find($id);

        $data['payment'] = $paymentModel
            ->where('consultation_id', $id)
            ->first();

        return view('payments/success', $data);
    }
}