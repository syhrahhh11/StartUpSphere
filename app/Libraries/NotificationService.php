<?php

namespace App\Libraries;

use App\Models\NotificationModel;

class NotificationService
{
    public static function create(
        $userId,
        $title,
        $message,
        $type='info',
        $relatedId=null
    )
    {
        $model = new NotificationModel();

        $model->insert([

            'user_id'=>$userId,

            'title'=>$title,

            'message'=>$message,

            'type'=>$type,

            'related_id'=>$relatedId

        ]);
    }
}