<?php

namespace App\Controllers;

use App\Models\NotificationModel;

class Notification extends BaseController
{
    public function index()
    {
        $notificationModel = new NotificationModel();

        $data['notifications'] = $notificationModel

            ->where('user_id', session()->get('id'))

            ->orderBy('created_at', 'DESC')

            ->findAll();

        return view('notifications/index', $data);
    }

    /*=========================================
    Mark Notification as Read
    =========================================*/

    public function read($id)
    {
        $notificationModel = new NotificationModel();

        $notification = $notificationModel->find($id);

        if(!$notification)
        {
            return redirect()->back();
        }

        if($notification['user_id'] != session()->get('id'))
        {
            return redirect()->back();
        }

        $notificationModel->update($id,[

            'is_read'=>1

        ]);

        return redirect()->back();
    }

    /*=========================================
    Delete Notification
    =========================================*/

    public function delete($id)
    {
        $notificationModel = new NotificationModel();

        $notification = $notificationModel->find($id);

        if(!$notification)
        {
            return redirect()->back();
        }

        if($notification['user_id'] != session()->get('id'))
        {
            return redirect()->back();
        }

        $notificationModel->delete($id);

        return redirect()

            ->back()

            ->with('success','Notification deleted.');
    }

    public function readAll()
    {
        $model = new \App\Models\NotificationModel();

        $model

            ->where('user_id', session()->get('id'))

            ->set(['is_read'=>1])

            ->update();

        return redirect()->back();
    }
}