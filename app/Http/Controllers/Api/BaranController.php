<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bargh_Ticket;
use App\Models\Hole;
use App\Models\Piece;
use Illuminate\Http\Request;

class BaranController extends Controller
{
    const APIKEY = 'bs5aih@niu3@vyi4cr@iiuisj@fnrtsi@2323';

    public function createElectricityTicket(Request $request)
    {
        $this->validateAPIKey();

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'number_file' => 'required|numeric',
            'id_payment' => 'required|numeric',
            'id_ticket' => 'required|numeric',
            'link_payment' => 'required',
            'body_contor' => 'required|numeric',
            'masraf_kol' => 'required|numeric',
            'payment_deadline' => 'required|date',
            'from_date' => 'required|date',
            'to_date' => 'required|date',
        ]);

        $hole = Hole::query()->where('Shomare_bargh', $request->id_ticket)->first();

        abort_if(!$hole, 404, 'Not found hole');

        Bargh_Ticket::create([
            'hole_id' => $hole->id,
            'name' => $request->name,
            'price' => $request->price,
            'parvandeh' => $request->number_file,
            'id_payment' => $request->id_payment,
            'id_ticket' => $request->id_ticket,
            'is_pay' => 0 /*todo: Electricity_Ticket is_pay*/,
            'link_payment' => $request->link_payment,
            'body_contor' => $request->body_contor,
            'masraf_kol' => $request->masraf_kol,
            'payment_deadline' => $request->payment_deadline,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'refrence_bank' => 1111 /*todo: Electricity_Ticket refrence_bank*/,

        ]);

        return 'successful';

    }

    public function validateAPIKey()
    {
        if (request('key', '') !== self::APIKEY) abort(403, 'Wrong Api Key');
    }

    public function piece($key, Piece $piece)
    {
        $this->validateAPIKey();

        $data = array_merge($piece->toArray(), [
            'DateAbGhabli' => $piece->owner['DateAbGhabli'],
        ]);

        return response()->json($data);
    }
}
