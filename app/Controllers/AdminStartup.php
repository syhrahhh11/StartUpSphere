<?php

namespace App\Controllers;

use App\Models\StartupModel;
use App\Models\NotificationModel;

class AdminStartup extends BaseController
{
    public function index()
    {
        $model = new StartupModel();

        $search = $this->request->getGet('search');

        $builder = $model

            ->select("
                startups.*,
                users.fullname
            ")

            ->join(
                'users',
                'users.id = startups.user_id'
            );

        if(!empty($search))
        {
            $builder

                ->groupStart()

                ->like('startup_name',$search)

                ->orLike('users.fullname',$search)

                ->orLike('category',$search)

                ->groupEnd();
        }

        $data['startups'] = $builder

            ->orderBy('startups.id','DESC')

            ->findAll();

        $data['search'] = $search;

        $data['pending'] = $model
            ->where('status','Pending')
            ->countAllResults();

        $data['approved'] = $model
            ->where('status','Approved')
            ->countAllResults();

        $data['rejected'] = $model
            ->where('status','Rejected')
            ->countAllResults();

        return view('admin/startups/index',$data);
    }

    public function view($id)
    {
        $model = new StartupModel();

        $startup = $model

            ->select('
                startups.*,
                users.fullname,
                users.email
            ')

            ->join(
                'users',
                'users.id = startups.user_id'
            )

            ->where('startups.id',$id)

            ->first();

        if(!$startup)
        {
            return redirect()

                ->to('admin/startups')

                ->with('error','Startup not found.');
        }

        return view('admin/startups/view',[

            'startup'=>$startup

        ]);
    }

    public function approve($id)
    {
        $model = new StartupModel();

        $startup = $model->find($id);

        if(!$startup)
        {
            return redirect()->back();
        }

        $model->update($id,[

            'status'=>'Approved'

        ]);

        $notification = new NotificationModel();

        $notification->insert([

            'user_id'=>$startup['user_id'],

            'title'=>'🎉 Startup Approved',

            'message'=>'Congratulations! Your startup "'.$startup['startup_name'].'" has been approved by the administrator. You can now request mentors and consultations.',

            'is_read'=>0

        ]);

        return redirect()

            ->back()

            ->with('success','Startup approved.');
    }

    public function reject($id)
    {
        $model = new StartupModel();

        $startup = $model->find($id);

        if(!$startup)
        {
            return redirect()->back();
        }

        $model->update($id,[

            'status'=>'Rejected'

        ]);

        $notification = new NotificationModel();

        $notification->insert([

            'user_id'=>$startup['user_id'],

            'title'=>'❌ Startup Rejected',

            'message'=>'Your startup "'.$startup['startup_name'].'" has been rejected. Please review your startup information and submit it again.',

            'is_read'=>0

        ]);

        return redirect()

            ->back()

            ->with('success','Startup rejected.');
    }

    public function delete($id)
    {
        $model = new StartupModel();

        $startup = $model->find($id);

        if (!$startup)
        {
            return redirect()
                ->back()
                ->with('error', 'Startup not found.');
        }

        $notification = new NotificationModel();

        $notification->insert([

            'user_id' => $startup['user_id'],

            'title'=>'🗑 Startup Removed',

            'message'=>'Your startup "'.$startup['startup_name'].'" has been removed by the administrator.',

            'is_read' => 0

        ]);

        $model->delete($id);

        return redirect()
            ->back()
            ->with('success', 'Startup deleted successfully.');
    }
}