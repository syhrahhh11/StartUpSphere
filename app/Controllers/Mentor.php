<?php

namespace App\Controllers;

use App\Models\MentorRequestModel;
use App\Models\MentorPricingModel;
use App\Models\ConsultationModel;
use App\Models\ConsultationPackageModel;
use App\Libraries\NotificationService;
use App\Models\FeedbackModel;
use App\Models\PaymentModel;

class Mentor extends BaseController
{
    /*=========================================
    Mentor Dashboard
    =========================================*/
    public function index()
    {
        $mentorId = session()->get('id');

        $requestModel = new MentorRequestModel();
        $consultationModel = new ConsultationModel();

        // ==============================
        // Dashboard Statistics
        // ==============================

        $data['pending'] = (new MentorRequestModel())
            ->where('mentor_id', $mentorId)
            ->where('status', 'Pending')
            ->countAllResults();

        $data['accepted'] = (new MentorRequestModel())
            ->where('mentor_id', $mentorId)
            ->where('status', 'Accepted')
            ->countAllResults();

        $data['rejected'] = (new MentorRequestModel())
            ->where('mentor_id', $mentorId)
            ->where('status', 'Rejected')
            ->countAllResults();

        $data['scheduled'] = (new ConsultationModel())
            ->where('mentor_id', $mentorId)
            ->where('status', 'Scheduled')
            ->countAllResults();

        $data['completed'] = (new ConsultationModel())
            ->where('mentor_id', $mentorId)
            ->where('status', 'Completed')
            ->countAllResults();

        // ==============================
        // Average Rating
        // ==============================

        $feedbackModel = new FeedbackModel();

        $rating = $feedbackModel
            ->selectAvg('rating')
            ->where('mentor_id', $mentorId)
            ->first();

        $data['averageRating'] = $rating['rating'] ?? 0;


        // ==============================
        // Mentor Earnings
        // ==============================

        $paymentModel = new PaymentModel();

        $earning = $paymentModel
            ->selectSum('mentor_income')
            ->join(
                'consultations',
                'consultations.id = payments.consultation_id'
            )
            ->where(
                'consultations.mentor_id',
                $mentorId
            )
            ->where(
                'payments.status',
                'Paid'
            )
            ->first();

        $data['mentorRevenue'] = $earning['mentor_income'] ?? 0;

        // ==============================
        // Latest 5 Mentor Requests
        // ==============================

        $data['latestRequests'] = $requestModel

            ->select("
                mentor_requests.*,
                startups.startup_name,
                startups.category,
                startups.startup_logo,
                users.fullname AS founder_name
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

            ->limit(5)

            ->find();

        // ==============================
        // Latest 5 Consultations
        // ==============================

        $data['latestConsultations'] = $consultationModel

            ->select("
                consultations.*,
                startups.startup_name,
                founder.fullname AS founder_name
            ")

            ->join(
                'startups',
                'startups.id = consultations.startup_id'
            )

            ->join(
                'users founder',
                'founder.id = consultations.founder_id'
            )

            ->where(
                'consultations.mentor_id',
                $mentorId
            )

            ->orderBy(
                'consultations.id',
                'DESC'
            )

            ->limit(5)

            ->find();

        return view(
            'mentor/dashboard',
            $data
        );
    }

    /*=========================================
    Accept Mentor Request
    =========================================*/
    public function accept($id)
    {
        $requestModel = new MentorRequestModel();
        $consultationModel = new ConsultationModel();

        $request = $requestModel->find($id);

        if (!$request) {
            return redirect()
                ->back()
                ->with('error', 'Mentor request not found.');
        }

        // Already accepted
        if ($request['status'] == 'Accepted') {
            return redirect()
                ->back()
                ->with('error', 'This request has already been accepted.');
        }

        // Update request
        $requestModel->update($id, [
            'status' => 'Accepted'
        ]);

        // Create consultation only if it doesn't exist
        $consultation = $consultationModel
            ->where('mentor_request_id', $id)
            ->first();

        if (!$consultation) {

            $consultationModel->insert([

                'mentor_request_id' => $id,

                'startup_id' => $request['startup_id'],

                'founder_id' => $request['user_id'],

                'mentor_id' => session()->get('id'),

                'consultation_fee' => 0,

                'duration' => 0,

                'total_price' => 0,

                'status' => 'Pending Payment'

            ]);

        }

        NotificationService::create(

            $request['user_id'],

            'Mentor Request Accepted',

            'Your mentor request has been accepted. Please proceed with payment.',

            'success',

            $id

        );

        return redirect()

            ->back()

            ->with('success', 'Mentor request accepted successfully.');
    }

    /*=========================================
    Reject Mentor Request
    =========================================*/
    public function reject($id)
    {
        $requestModel = new MentorRequestModel();

        $request = $requestModel->find($id);

        if (!$request) {

            return redirect()

                ->back()

                ->with('error', 'Mentor request not found.');
        }

        if ($request['status'] == 'Rejected') {

            return redirect()

                ->back()

                ->with('error', 'Request already rejected.');
        }

        $requestModel->update($id, [

            'status' => 'Rejected'

        ]);

        NotificationService::create(

            $request['user_id'],

            'Mentor Request Rejected',

            'Unfortunately your mentor request has been rejected by the mentor.',

            'danger',

            $id

        );

        return redirect()

            ->back()

            ->with('success', 'Mentor request rejected successfully.');
    }

    /*=========================================
    View Request
    =========================================*/
    public function view($id)
    {
        $model = new MentorRequestModel();

        $data['request'] = $model
            ->select('
                mentor_requests.*,
                startups.*,
                users.fullname AS founder_name,
                users.email
            ')
            ->join('startups', 'startups.id=mentor_requests.startup_id')
            ->join('users', 'users.id=mentor_requests.user_id')
            ->where('mentor_requests.id', $id)
            ->first();

        return view('mentor/view_request', $data);
    }

    public function pricing()
    {
    $model = new MentorPricingModel();

    $data['pricing'] = $model
        ->where('mentor_id', session()->get('id'))
        ->first();

    return view('mentor/pricing', $data);
    }

    public function savePricing()
    {
        $model = new MentorPricingModel();

        $existing = $model
            ->where('mentor_id', session()->get('id'))
            ->first();

        $data = [

            'mentor_id' => session()->get('id'),

            'specialization' => $this->request->getPost('specialization'),

            'qualification' => $this->request->getPost('qualification'),

            'years_experience' => $this->request->getPost('years_experience'),

            'availability' => $this->request->getPost('availability'),

            'profile_description' => $this->request->getPost('profile_description')

        ];

        if($existing)
        {
            $model->update($existing['id'],$data);
        }
        else
        {
            $model->insert($data);
        }

        return redirect()
            ->to('/mentor/pricing')
            ->with('success','Consultation profile updated successfully.');
    }

    /*=========================================
    Mentor Marketplace (Founder View)
    =========================================*/

    public function marketplace()
    {
        $pricingModel = new \App\Models\MentorPricingModel();

        $keyword = $this->request->getGet('search');

        $builder = $pricingModel

            ->select("
                mentor_pricing.*,
                users.fullname,
                users.profile_picture
            ")

            ->join(
                'users',
                'users.id=mentor_pricing.mentor_id'
            )

            ->where('users.role','mentor');

        if(!empty($keyword))
        {
            $builder->groupStart()

                ->like('users.fullname',$keyword)

                ->orLike('specialization',$keyword)

                ->orLike('qualification',$keyword)

                ->groupEnd();
        }

        $data['mentors'] = $builder

        ->select("
            mentor_pricing.*,
            users.fullname,
            users.profile_picture,
            COALESCE(AVG(feedback.rating),0) AS average_rating,
            COUNT(feedback.id) AS total_reviews
        ")

        ->join(
            'feedback',
            'feedback.mentor_id = mentor_pricing.mentor_id',
            'left'
        )

        ->groupBy('mentor_pricing.mentor_id')

        ->orderBy('average_rating','DESC')

        ->findAll();

        $data['search']=$keyword;

        $data['totalMentor']=count($data['mentors']);

        return view('mentor/marketplace',$data);
    }

    /*=========================================
    Consultation Packages
    =========================================*/

    public function packages()
    {
        $packageModel = new ConsultationPackageModel();

        $data['packages'] = $packageModel
            ->where('mentor_id', session()->get('id'))
            ->findAll();

        return view('mentor/packages', $data);
    }

    /*=========================================
    Save Package
    =========================================*/

    public function savePackage()
    {
        $packageModel = new ConsultationPackageModel();

        $packageModel->insert([

            'mentor_id' => session()->get('id'),

            'package_name' => $this->request->getPost('package_name'),

            'duration' => $this->request->getPost('duration'),

            'price' => $this->request->getPost('price'),

            'description' => $this->request->getPost('description')

        ]);

        return redirect()
            ->to('/mentor/packages')
            ->with('success','Package added successfully.');
    }

    /*=========================================
    Mentor Consultations
    =========================================*/
    public function consultations()
    {
        $consultationModel = new ConsultationModel();

        $data['consultations'] = $consultationModel

            ->select("
                consultations.*,
                startups.startup_name,
                founder.fullname AS founder_name,
                payments.payment_method,
                payments.transaction_id,
                payments.amount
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
                'payments',
                'payments.consultation_id = consultations.id',
                'left'
            )

            ->where(
                'consultations.mentor_id',
                session()->get('id')
            )

            ->orderBy(
                'consultations.id',
                'DESC'
            )

            ->findAll();

        return view(
            'mentor/consultations',
            $data
        );
    }

    /*=========================================
    View Consultation
    =========================================*/
    public function viewConsultation($id)
    {
        $consultationModel = new ConsultationModel();

        $consultation = $consultationModel

            ->select("
                consultations.*,
                startups.startup_name,
                founder.fullname AS founder_name,
                founder.email,
                payments.transaction_id,
                payments.payment_method,
                payments.amount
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
                'payments',
                'payments.consultation_id = consultations.id',
                'left'
            )

            ->where(
                'consultations.id',
                $id
            )

            ->where(
                'consultations.mentor_id',
                session()->get('id')
            )

            ->first();

        if(!$consultation)
        {
            return redirect()

                ->to('/mentor/consultations')

                ->with('error','Consultation not found.');
        }

        return view(

            'mentor/view_consultation',

            [

                'consultation'=>$consultation

            ]

        );
    }

    /*=========================================
    Schedule Meeting
    =========================================*/

    public function scheduleMeeting($id)
    {
        $model = new ConsultationModel();

        $consultation = $model->find($id);

        if(!$consultation)
        {
            return redirect()
                ->back()
                ->with('error','Consultation not found.');
        }

        if($consultation['status'] != 'Scheduled')
        {
            return redirect()
                ->back()
                ->with('error','Consultation is not ready to schedule.');
        }

        $model->update($id,[

            'meeting_date'=>$this->request->getPost('meeting_date'),

            'meeting_time'=>$this->request->getPost('meeting_time'),

            'meeting_link'=>$this->request->getPost('meeting_link'),

            'status'=>'Scheduled'

        ]);

        NotificationService::create(

            $consultation['founder_id'],

            'Consultation Scheduled',

            'Your mentor has scheduled your consultation session.',

            'success',

            $id

        );

        return redirect()

            ->to('/mentor/consultations')

            ->with('success','Meeting scheduled successfully.');
    }

    /*=========================================
    Complete Consultation
    =========================================*/
    public function completeConsultation($id)
    {
        $consultationModel = new ConsultationModel();

        $consultation = $consultationModel->find($id);

        if(!$consultation)
        {
            return redirect()
                ->back()
                ->with('error','Consultation not found.');
        }

        if($consultation['status'] != 'Scheduled')
        {
            return redirect()
                ->back()
                ->with('error','Only scheduled consultations can be completed.');
        }

        $consultationModel->update($id,[

            'status'=>'Completed'

        ]);

        NotificationService::create(

            $consultation['founder_id'],

            'Consultation Completed',

            'Your consultation has been completed. You may now leave feedback for your mentor.',

            'success',

            $id

        );

        return redirect()

            ->to('/mentor/consultations')

            ->with(
                'success',
                'Consultation marked as completed successfully.'
            );
        }

        public function profile($id)
        {
            $pricingModel = new MentorPricingModel();

            $data['mentor'] = $pricingModel

                ->select("
                    mentor_pricing.*,
                    users.fullname,
                    users.profile_picture,
                    users.email
                ")

                ->join('users','users.id=mentor_pricing.mentor_id')

                ->where('mentor_pricing.mentor_id',$id)

                ->first();

            return view('mentor/profile',$data);
        }

    /*======================================================
    MENTOR EARNINGS
    ======================================================*/
    public function earnings()
    {
        $consultationModel = new \App\Models\ConsultationModel();

        $mentorId = session()->get('id');

        $data['payments'] = $consultationModel

            ->select("
                consultations.*,
                payments.transaction_id,
                payments.payment_method,
                payments.amount,
                payments.platform_fee,
                payments.mentor_income,
                payments.status,
                startups.startup_name,
                users.fullname AS founder_name
            ")

            ->join(
                'payments',
                'payments.consultation_id = consultations.id',
                'left'
            )

            ->join(
                'startups',
                'startups.id = consultations.startup_id'
            )

            ->join(
                'users',
                'users.id = consultations.founder_id'
            )

            ->where(
                'consultations.mentor_id',
                $mentorId
            )

            ->orderBy(
                'consultations.id',
                'DESC'
            )

            ->findAll();

        $data['totalEarnings']=0;
        $data['monthlyEarnings']=0;
        $data['completedPayments']=0;
        $data['pendingPayments']=0;

        foreach($data['payments'] as $row)
        {
            if($row['status']=="Paid")
            {
                $data['totalEarnings'] += $row['mentor_income'];

                $data['completedPayments']++;

                if(
                    !empty($row['created_at']) &&
                    date('m',strtotime($row['created_at']))==date('m') &&
                    date('Y',strtotime($row['created_at']))==date('Y')
                )
                {
                    $data['monthlyEarnings'] += $row['mentor_income'];
                }
            }
            else
            {
                $data['pendingPayments']++;
            }
        }

        return view(
            'mentor/earnings',
            $data
        );
    }
}