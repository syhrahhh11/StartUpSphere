<?php

namespace App\Controllers;

use App\Models\FeedbackModel;
use App\Models\ConsultationModel;
use App\Libraries\NotificationService;

class Feedback extends BaseController
{
    public function index()
    {
        $model = new FeedbackModel();

        $data['feedbacks'] = $model

            ->select("
                feedback.*,
                startups.startup_name,
                mentor.fullname AS mentor_name,
                founder.fullname AS founder_name
            ")

            ->join('startups','startups.id=feedback.startup_id')

            ->join('users mentor','mentor.id=feedback.mentor_id')

            ->join('users founder','founder.id=feedback.user_id')

            ->orderBy('feedback.id','DESC')

            ->findAll();

        return view('feedback/index',$data);
    }

    public function create()
    {
        $consultationModel = new ConsultationModel();
        $feedbackModel = new FeedbackModel();

        $consultationId = $this->request->getGet('consultation');

        $consultation = $consultationModel

            ->select("
                consultations.*,
                startups.startup_name,
                mentor.fullname AS mentor_name
            ")

            ->join('startups','startups.id=consultations.startup_id')

            ->join('users mentor','mentor.id=consultations.mentor_id')

            ->where('consultations.id',$consultationId)

            ->where('consultations.founder_id',session()->get('id'))

            ->first();

        if(!$consultation)
        {
            return redirect()

                ->to('/consultations')

                ->with('error','Consultation not found.');
        }

        // Only completed consultation can receive feedback
        if($consultation['status'] != 'Completed')
        {
            return redirect()

                ->to('/consultations')

                ->with('error','Feedback can only be submitted after the consultation is completed.');
        }

        // Prevent duplicate feedback
        $existing = $feedbackModel

            ->where('consultation_id',$consultationId)

            ->where('user_id',session()->get('id'))

            ->first();

        if($existing)
        {
            return redirect()

                ->to('/consultations')

                ->with('error','You have already submitted feedback.');
        }

        return view('feedback/create',[

            'consultation'=>$consultation

        ]);
    }
    public function save()
    {
        $model = new FeedbackModel();

        $consultationId = $this->request->getPost('consultation_id');

        $existing = $model

            ->where('consultation_id',$consultationId)

            ->where('user_id',session()->get('id'))

            ->first();

        if($existing)
        {
            return redirect()

                ->back()

                ->with('error','You have already submitted feedback for this consultation.');
        }

        $consultation = (new ConsultationModel())->find($consultationId);

        if(!$consultation || $consultation['status'] != 'Completed')
        {
            return redirect()

                ->back()

                ->with('error','Feedback is only allowed after the consultation has been completed.');
        }

        $model->insert([

            'consultation_id'=>$consultationId,

            'startup_id'=>$this->request->getPost('startup_id'),

            'mentor_id'=>$this->request->getPost('mentor_id'),

            'user_id'=>session()->get('id'),

            'rating'=>$this->request->getPost('rating'),

            'comment'=>$this->request->getPost('comment'),

            'feedback_for'=>$this->request->getPost('feedback_for')

        ]);

        NotificationService::create(

            $this->request->getPost('mentor_id'),

            'New Feedback Received',

            'A founder has submitted feedback for your consultation.',

            'success'

        );

        return redirect()

            ->to('/feedback')

            ->with('success','Feedback submitted successfully.');
    }

    public function delete($id)
    {
        $model = new FeedbackModel();

        $model->delete($id);

        return redirect()

            ->back()

            ->with('success','Feedback deleted.');
    }
}