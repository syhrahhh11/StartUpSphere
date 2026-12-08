<?php

namespace App\Controllers;

use App\Models\MentorRequestModel;
use App\Models\StartupModel;
use App\Models\UserModel;
use App\Libraries\NotificationService;

class MentorRequest extends BaseController
{

    /*==================================================
    Display Mentor Request Page
    ==================================================*/
    public function index()
    {
        $mentorModel = new MentorRequestModel();

        $data['requests'] = $mentorModel
        ->select('
            mentor_requests.*,
            startups.startup_name,
            startups.startup_logo,
            startups.category,
            users.fullname AS mentor_name
        ')
        ->join('startups', 'startups.id = mentor_requests.startup_id')
        ->join('users', 'users.id = mentor_requests.mentor_id')
        ->where('mentor_requests.user_id', session()->get('id'))
        ->orderBy('mentor_requests.id', 'DESC')
        ->findAll();

        $data['pending'] = $mentorModel
            ->where('user_id', session()->get('id'))
            ->where('status', 'Pending')
            ->countAllResults();

        $data['accepted'] = $mentorModel
            ->where('user_id', session()->get('id'))
            ->where('status', 'Accepted')
            ->countAllResults();

        $data['rejected'] = $mentorModel
            ->where('user_id', session()->get('id'))
            ->where('status', 'Rejected')
            ->countAllResults();

        $data['total'] = $mentorModel
            ->where('user_id', session()->get('id'))
            ->countAllResults();

        return view(
            'mentor_requests/index',
            $data
        );
    }

    /*==================================================
      Display Request Form
    ==================================================*/
    public function create()
    {
        $startupModel = new StartupModel();

        $pricingModel = new \App\Models\MentorPricingModel();

        $data['startups'] = $startupModel
            ->where('user_id', session()->get('id'))
            ->findAll();

        $data['mentors'] = $pricingModel

            ->select('
                mentor_pricing.*,
                users.fullname,
                users.profile_picture
            ')

            ->join(
                'users',
                'users.id = mentor_pricing.mentor_id'
            )

            ->where('users.role', 'mentor')

            ->orderBy('users.fullname', 'ASC')

            ->findAll();

        return view(
            'mentor_requests/create',
            $data
        );
    }

    /*==================================================
      Save Request
    ==================================================*/
    public function store()
    {
    $mentorModel = new MentorRequestModel();

    $pricingModel = new \App\Models\MentorPricingModel();

    $mentor = $pricingModel
        ->where('mentor_id', $this->request->getPost('mentor_id'))
        ->first();

    $amount = 0;

    if($mentor)
    {
        $amount = 0;
    }

    $mentorModel->save([

        'user_id' => session()->get('id'),

        'startup_id' => $this->request->getPost('startup_id'),

        'mentor_id' => $this->request->getPost('mentor_id'),

        'message' => $this->request->getPost('message'),

        'status' => 'Pending',

        'payment_status' => 'Pending',

        'amount' => $amount

    ]);

    $requestId = $mentorModel->getInsertID();

    NotificationService::create(

        session()->get('id'),

        'Mentor Request Sent',

        'Your mentor request has been submitted successfully.',

        'info',

        $requestId

    );

    NotificationService::create(

        $this->request->getPost('mentor_id'),

        'New Mentor Request',

        'A founder has requested you as their mentor. Please review the request.',

        'primary',

        $requestId

    );

    return redirect()->to('/checkout/'.$requestId);
    }

    public function cancel($id)
    {
    $mentorModel = new MentorRequestModel();

    $request = $mentorModel->find($id);

    if (!$request) {

        return redirect()
            ->to('/mentor-request')
            ->with('error', 'Request not found.');

    }

    // Security:
    // Only allow the founder who created this request to cancel it.

    if ($request['user_id'] != session()->get('id')) {

        return redirect()
            ->to('/mentor-request')
            ->with('error', 'Unauthorized.');

    }

    $mentorModel->delete($id);

    return redirect()
        ->to('/mentor-request')
        ->with('success', 'Mentor request cancelled successfully.');

    }

}