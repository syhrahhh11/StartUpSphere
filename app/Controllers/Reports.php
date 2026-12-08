<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\StartupModel;
use App\Models\ConsultationModel;
use App\Models\PaymentModel;

class Reports extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $startupModel = new StartupModel();
        $consultationModel = new ConsultationModel();
        $paymentModel = new PaymentModel();

        $mentorRequestModel = new \App\Models\MentorRequestModel();
        $feedbackModel = new \App\Models\FeedbackModel();

        /*=========================================
        USER STATISTICS
        =========================================*/

        $data['totalUsers'] = $userModel->countAll();

        $data['totalFounders'] = $userModel
            ->where('role','founder')
            ->countAllResults();

        $data['totalMentors'] = $userModel
            ->where('role','mentor')
            ->countAllResults();

        $data['totalAdmins'] = $userModel
            ->where('role','admin')
            ->countAllResults();

        /*=========================================
        STARTUP STATISTICS
        =========================================*/

        $data['totalStartup'] = $startupModel->countAll();

        $data['approvedStartup'] = $startupModel
            ->where('status','Approved')
            ->countAllResults();

        $data['pendingStartup'] = $startupModel
            ->where('status','Pending')
            ->countAllResults();

        $data['rejectedStartup'] = $startupModel
            ->where('status','Rejected')
            ->countAllResults();

        /*=========================================
        CONSULTATION
        =========================================*/

        $data['totalConsultation'] = $consultationModel->countAll();

        $data['mentorRequests'] = $mentorRequestModel->countAll();

        /*=========================================
        FEEDBACK
        =========================================*/

        $data['totalFeedback'] = $feedbackModel->countAll();

        /*=========================================
        PAYMENT
        =========================================*/

        $data['totalRevenue'] = $paymentModel
            ->selectSum('amount')
            ->where('status','Paid')
            ->first()['amount'] ?? 0;

        /*=========================================
        RECENT USERS
        =========================================*/

        $data['latestUsers'] = $userModel
            ->orderBy('id','DESC')
            ->limit(5)
            ->findAll();

        /*=========================================
        RECENT STARTUPS
        =========================================*/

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

            ->findAll();

        return view('reports/index',$data);
    }

    public function exportExcel()
    {
        $startupModel = new \App\Models\StartupModel();

        $data = $startupModel

            ->select('
                startups.*,
                users.fullname
            ')

            ->join(
                'users',
                'users.id = startups.user_id'
            )

            ->orderBy('startups.id','DESC')

            ->findAll();

        $filename = 'Startup_Report_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        $file = fopen('php://output','w');

        fputcsv($file,[
            'ID',
            'Founder',
            'Startup',
            'Category',
            'Stage',
            'Status',
            'Created At'
        ]);

        foreach($data as $row)
        {
            fputcsv($file,[

                $row['id'],

                $row['fullname'],

                $row['startup_name'],

                $row['category'],

                $row['stage'],

                $row['status'],

                $row['created_at']

            ]);
        }

        fclose($file);

        exit;
    }

    public function exportPdf()
    {
        $userModel = new \App\Models\UserModel();
        $startupModel = new \App\Models\StartupModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $mentorRequestModel = new \App\Models\MentorRequestModel();
        $feedbackModel = new \App\Models\FeedbackModel();
        $paymentModel = new \App\Models\PaymentModel();

        $data['totalUsers'] = $userModel->countAll();

        $data['totalFounders'] = $userModel
            ->where('role','founder')
            ->countAllResults();

        $data['totalMentors'] = $userModel
            ->where('role','mentor')
            ->countAllResults();

        $data['totalAdmins'] = $userModel
            ->where('role','admin')
            ->countAllResults();

        $data['totalStartup'] = $startupModel->countAll();

        $data['approvedStartup'] = $startupModel
            ->where('status','Approved')
            ->countAllResults();

        $data['pendingStartup'] = $startupModel
            ->where('status','Pending')
            ->countAllResults();

        $data['rejectedStartup'] = $startupModel
            ->where('status','Rejected')
            ->countAllResults();

        $data['mentorRequests'] = $mentorRequestModel->countAll();

        $data['totalConsultation'] = $consultationModel->countAll();

        $data['totalFeedback'] = $feedbackModel->countAll();

        $data['totalRevenue'] = $paymentModel
            ->selectSum('amount')
            ->where('status','Paid')
            ->first()['amount'] ?? 0;

        $data['latestUsers'] = $userModel
            ->orderBy('id','DESC')
            ->limit(10)
            ->findAll();

        $data['latestStartup'] = $startupModel

            ->select('
                startups.*,
                users.fullname
            ')

            ->join(
                'users',
                'users.id=startups.user_id'
            )

            ->orderBy('startups.id','DESC')

            ->limit(10)

            ->findAll();

        return view('reports/pdf',$data);
    }
}