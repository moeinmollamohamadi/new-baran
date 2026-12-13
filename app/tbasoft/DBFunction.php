<?php

namespace App\tbasoft;

use App\Models\Drop;
use App\Models\DropAcceptOwner;
use App\Models\DropPorbYear;
use Kavoshgaran\Session\SessionManager;

class DBFunction
{

    public static function count_accept_drop($dropid)
    {
        $Year = verta()->year;
        return DropAcceptOwner::query()->where('drop_id', $dropid)->where('year', $Year)->count();
    }

    public static function Is_Accept_This_User_Drop_This_Year($dropid, $owner_id)
    {

        $Year = verta()->year;

        $count = DropAcceptOwner::query()->where('drop_id', $dropid)->where('year', $Year)->where('owner_id', $owner_id)->count();

        if ($count >= 1)
            return 1;
        else
            return 0;
    }

    ////////////drops/////////////////////////////////////////////////////
    ///
    /// drop is not use elqoint and is a coolaction
    ///
    ///

    public static function Can_Accept_Other($dropid)
    {

        $Year = verta()->year;

        return DropAcceptOwner::query()->where('drop_id', $dropid)->where('owner_id', SessionManager::getOwnerId())->where('year', $Year)->count();

        /*        if ($count >= 3)
                    return 0;
                else
                    return 1;*/
    }

    public static function Check_Accept_Agrical_This_Year($dropid)
    {

        $Year = verta()->year;

        $count = Drop::query()->where('id', $dropid)->where('IsAccept', '1')->where('AcceptYear', $Year)->count();

        if ($count >= 1)
            return 1;
        else
            return 0;
    }

    public static function Check_Accept_Agent_This_Year($dropid)
    {

        $Year = verta()->year;;

        $count = Drop::query()->where('id', $dropid)->where('IsAcceptAgent', '1')->where('AcceptYearAgent', $Year)->count();

        if ($count >= 1)
            return 1;
        else
            return 0;
    }

    public static function ShowProb($drop_id)
    {
        $this_year_shamsi = verta()->year;

        $find_prob = DropPorbYear::query()->where('drop_id', $drop_id)->where('year', $this_year_shamsi);
        if ($find_prob->count() > 0) {
            /*            $find_prob = DropPorbYear::query()->where('drop_id', $drop_id)->where('year', $this_year_shamsi)->first();*/
            return $find_prob->first()->prob;
        }
        return 25;
    }

    public function sendNotification($reg_ids, $title = "", $body = "")
    {

        $serverKey = "AAAA7mHvVRA:APA91bFBbPNXv7Hn7M1wJA_yvQEp1R33fFCc91OGpx1HdxDaYtgWZ2nBV-HvxsxGPUk-Sl01xAn2ugUifkGqpoCUEIQNTVFwyKva6aHPNqgRfvWjqrygjwte_SNLYf9cmjm1o0GJprVK";

        if ($serverKey != "") {
            ini_set("allow_url_fopen", "On");

            $data =
                [
                    "registration_ids" => $reg_ids,

                    "notification" => [
                        "body" => $body,
                        "title" => $title,
                        "click_action" => "FLUTTER_NOTIFICATION_CLICK"
                    ],
                    "data" => [
                        "body" => $body,
                        "title" => $title,
                        "click_action" => "FLUTTER_NOTIFICATION_CLICK"
                    ]
                ];


            $options = array(
                'http' => array(
                    'method' => 'POST',
                    'content' => json_encode($data),
                    'header' => "Content-Type: application/json\r\n" .
                        "Accept: application/json\r\n" .
                        "Authorization:key=" . $serverKey
                )
            );

            $context = stream_context_create($options);
            $result = file_get_contents("https://fcm.googleapis.com/fcm/send", false, $context);
            return json_decode($result);
        }
        return false;
    }

    public function sendBadge($reg_id, $Badge = "0", $is_Hole = false)
    {

        $serverKey = "AAAA7mHvVRA:APA91bFBbPNXv7Hn7M1wJA_yvQEp1R33fFCc91OGpx1HdxDaYtgWZ2nBV-HvxsxGPUk-Sl01xAn2ugUifkGqpoCUEIQNTVFwyKva6aHPNqgRfvWjqrygjwte_SNLYf9cmjm1o0GJprVK";

        if ($serverKey != "") {
            ini_set("allow_url_fopen", "On");

            if ($is_Hole == true) {
                $data =
                    [
                        "registration_ids" => $reg_id,
                        "data" => [
                            "badge" => $Badge,
                        ]
                    ];
            } else if ($is_Hole == false) {
                $data =
                    [
                        "registration_ids" => [$reg_id],
                        "data" => [
                            "badge" => $Badge,
                        ]
                    ];
            } else {
                return false;
            }


            $options = array(
                'http' => array(
                    'method' => 'POST',
                    'content' => json_encode($data),
                    'header' => "Content-Type: application/json\r\n" .
                        "Accept: application/json\r\n" .
                        "Authorization:key=" . $serverKey
                )
            );

            $context = stream_context_create($options);
            $result = file_get_contents("https://fcm.googleapis.com/fcm/send", false, $context);
            return json_decode($result);
        }
        return false;
    }


    /////////////////////END DROPS/////////////////////////////////////////////////////


}
