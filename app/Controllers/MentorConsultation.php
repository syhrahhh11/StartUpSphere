<?php

namespace App\Controllers;

use App\Models\MentorRequestModel;
use App\Models\NotificationModel;

class MentorConsultation extends BaseController
{
    /*=========================================
    Consultation Request List
    =========================================*/
    public function index()
    {
        $mentorId = session()->get('id');

        $model = new MentorRequestModel();

        $data['requests'] = $model

            ->select("
                mentor_requests.*,
                startups.startup_name,
                startups.startup_logo,
                startups.category,
                users.fullname AS founder_name,
                users.email
            ")

            ->join(
                'startups',
                'startups.id = mentor_requests.startup_id'
            )

            ->join(
                'users',
                'users.id = mentor_requests.user_id'
            )

            ->where(
                'mentor_requests.mentor_id',
                $mentorId
            )

            ->orderBy(
                'mentor_requests.id',
                'DESC'
            )

            ->findAll();

        $data['pending'] = $model
            ->where('mentor_id',$mentorId)
            ->where('status','Pending')
            ->countAllResults();

        $data['accepted'] = $model
            ->where('mentor_id',$mentorId)
            ->where('status','Accepted')
            ->countAllResults();

        $data['rejected'] = $model
            ->where('mentor_id',$mentorId)
            ->where('status','Rejected')
            ->countAllResults();

        return view(
            'mentor/consultation_requests',
            $data
        );
    }

    /*=========================================
    View Request
    =========================================*/

    public function view($id)
    {
        $model = new MentorRequestModel();

        $data['request'] = $model

            ->select("
                mentor_requests.*,
                startups.*,
                users.fullname AS founder_name,
                users.email
            ")

            ->join(
                'startups',
                'startups.id = mentor_requests.startup_id'
            )

            ->join(
                'users',
                'users.id = mentor_requests.user_id'
            )

            ->where(
                'mentor_requests.id',
                $id
            )

            ->first();

        if(!$data['request'])
        {
            return redirect()
                ->to('/mentor/requests');
        }

        return view(
            'mentor/view_request',
            $data
        );
    }

    /*=========================================
    Accept Request
    =========================================*/

    public function accept($id)
    {
        $requestModel = new \App\Models\MentorRequestModel();
        $consultationModel = new \App\Models\ConsultationModel();

        $request = $requestModel->find($id);

        if (!$request) {
            return redirect()->back()->with('error', 'Request not found.');
        }

        // Update mentor request
        $requestModel->update($id, [
            'status' => 'Accepted'
        ]);

        $consultationModel->insert([
    'mentor_request_id' => $id,
    'startup_id' => $request['startup_id'],
    'founder_id' => $request['user_id'],
    'mentor_id' => $request['mentor_id'],
    'consultation_fee' => 0,
    'duration' => 0,
    'total_price' => 0,
    'status' => 'Pending Payment'
]);

dd($consultationModel->errors(), $consultationModel->getInsertID());

        // Check if consultation already exists
        $exist = $consultationModel
            ->where('mentor_request_id', $id)
            ->first();

        if (!$exist) {

            $consultationModel->insert([

                'mentor_request_id' => $id,

                'startup_id'        => $request['startup_id'],

                'founder_id'        => $request['user_id'],

                'mentor_id'         => $request['mentor_id'],

                'consultation_fee'  => 0,

                'duration'          => 0,

                'total_price'       => 0,

                'status'            => 'Pending Payment'

            ]);
        }

        \App\Libraries\NotificationService::create(

            $request['user_id'],

            'Mentor Request Accepted',

            'Your request has been accepted. You can now proceed to payment.',

            'success'

        );

        return redirect()
            ->back()
            ->with('success', 'Request accepted successfully.');
    }

    /*=========================================
    Reject Request
    =========================================*/

    public function reject($id)
    {
        $model = new MentorRequestModel();

        $request = $model->find($id);

        if(!$request)
        {
            return redirect()->back();
        }

        $model->update($id,[

            'status'=>'Rejected'

        ]);

        $notification = new NotificationModel();

        $notification->insert([

            'user_id'=>$request['user_id'],

            'title'=>'Mentor Request Rejected',

            'message'=>'Your mentor request has been rejected.',

            'is_read'=>0

        ]);

        return redirect()

            ->back()

            ->with(
                'success',
                'Request rejected.'
            );
    }
}