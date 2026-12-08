<?php

namespace App\Controllers;

use App\Models\StartupModel;
use App\Models\MentorRequestModel;
use App\Models\FeedbackModel;
use App\Models\PaymentModel;

class Dashboard extends BaseController
{
    /*==================================================
    ADMIN DASHBOARD
    ==================================================*/
    public function admin()
    {
        $startupModel = new \App\Models\StartupModel();
        $userModel    = new \App\Models\UserModel();
        $mentorModel  = new \App\Models\MentorRequestModel();
        $feedbackModel= new \App\Models\FeedbackModel();

        /*------------------------------------------
        Dashboard Statistics
        ------------------------------------------*/

        $data['totalUsers'] = $userModel->countAll();

        $data['totalStartup'] = $startupModel->countAll();

        $data['pendingStartup'] = $startupModel
            ->where('status','Pending')
            ->countAllResults();

        $data['approvedStartup'] = $startupModel
            ->where('status','Approved')
            ->countAllResults();

        $data['mentorRequest'] = $mentorModel->countAll();

        $data['totalFeedback'] = $feedbackModel->countAll();

        /*------------------------------------------
        Latest Startup
        ------------------------------------------*/

        $data['latestStartup'] = $startupModel

            ->select('

                startups.*,

                users.fullname

            ')

            ->join(
                'users',
                'users.id=startups.user_id'
            )

            ->orderBy(
                'startups.id',
                'DESC'
            )

            ->limit(5)

            ->find();

            /*=========================================
            Latest Registered Users
            =========================================*/

            $data['latestUsers'] = $userModel

                ->orderBy('id','DESC')

                ->limit(5)

                ->findAll();

            /*=========================================
            Pending Startup List
            =========================================*/

            $data['pendingList'] = $startupModel

                ->select('
                    startups.*,
                    users.fullname
                ')

                ->join(
                    'users',
                    'users.id = startups.user_id'
                )

                ->where('startups.status','Pending')

                ->orderBy('startups.id','DESC')

                ->limit(5)

                ->findAll();

            /*=========================================
            Revenue Statistics
            =========================================*/

            $paymentModel = new PaymentModel();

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

            $data['totalTransactions'] = $paymentModel
                ->where('status','Paid')
                ->countAllResults();

        return view(
            'dashboard/admin',
            $data
        );
    }

    public function founder()
{
    // ===========================================
    // Load Models
    // ===========================================

    $startupModel = new StartupModel();
    $mentorModel = new MentorRequestModel();
    $feedbackModel = new FeedbackModel();

    // ===========================================
    // Get Current Login User ID
    // ===========================================

    $userId = session()->get('id');

    // ===========================================
    // Total Startup
    // ===========================================

    $data['totalStartup'] = $startupModel
        ->where('user_id', $userId)
        ->countAllResults();

    // ===========================================
    // Pending Mentor Request
    // ===========================================

    $data['pendingRequest'] = $mentorModel
    ->where('user_id', $userId)
    ->where('status', 'Pending')
    ->countAllResults();

    // ===========================================
    // Accepted Mentor
    // ===========================================

    $data['acceptedMentor'] = $mentorModel
        ->where('user_id', $userId)
    ->where('status', 'Accepted')
    ->countAllResults();

    // ===========================================
    // Rejected Mentor
    // ===========================================

    $data['rejectedMentor'] = $mentorModel
    ->where('user_id', $userId)
    ->where('status', 'Rejected')
    ->countAllResults();

    // ===========================================
    // Get Startup IDs
    // ===========================================

    $startupIds = $startupModel
        ->select('id')
        ->where('user_id', $userId)
        ->findAll();

    $ids = array_column($startupIds, 'id');

    // ===========================================
    // Total Feedback
    // ===========================================

    if(!empty($ids))
    {
        $data['totalFeedback'] = $feedbackModel
            ->whereIn('startup_id',$ids)
            ->countAllResults();
    }
    else
    {
        $data['totalFeedback']=0;
    }

    // ===========================================
    // Latest Startup List
    // ===========================================

    $data['startup'] = $startupModel
        ->where('user_id',$userId)
        ->orderBy('id','DESC')
        ->findAll();

    return view('dashboard/founder',$data);
    }

    public function mentor()
    {
        return view('dashboard/mentor');
    }
}