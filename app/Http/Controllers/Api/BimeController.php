<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CopmpanyApi;
use App\Models\CopmpanyHoles;
use App\Models\Hole;
use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use App\Models\HoleWind;
use App\Models\Owner;
use App\Models\Piece;
use App\Models\State;
use App\Models\Township;
use App\Repository\TempRepository;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator;

class BimeController extends Controller
{
    public function states(): JsonResponse
    {
        $holes_id = $this->getCompanyListHoles();

        abort_unless((bool)$holes_id, 404);

        $states = State::query()
            ->get()
            ->map($this->stateDataFormatter());

        return response()->json($states);
    }

    /**
     * @return array
     */
    private function getCompanyListHoles(): array
    {
        return $this->getCompanyHolesId($this->getCompany($this->getKey()));
    }

    private function getCompanyHolesId(CopmpanyApi $company): array
    {
        return CopmpanyHoles::query()->where('company_id', $company->id)->pluck('hole_id')->toArray();
    }

    private function getCompany(string $key)
    {
        return CopmpanyApi::query()->where('key', $key)->first();
    }

    /**
     * @return string
     */
    private function getKey(): string
    {
        $key = request()->header('Authorization', request('key'));

        abort_unless($key, 404);

        return $key;
    }

    private function stateDataFormatter(): Closure
    {
        return function ($state) {
            return [
                'name' => $state->name,
                'country' => $state->country,
            ];
        };
    }

    public function townships(): JsonResponse
    {
        $holes_id = $this->getCompanyListHoles();

        abort_unless((bool)$holes_id, 404);

        $townships = Township::query()
            ->get()
            ->map($this->townshipDataFormatter());

        return response()->json($townships);
    }

    private function townshipDataFormatter(): Closure
    {
        return function ($township) {
            return [
                'name' => $township->name,
                'state' => $township->state,
                'country' => $township->country,
            ];
        };
    }

    public function holeTownships(Hole $hole): JsonResponse
    {
        $this->validateHoleOwnerShip($hole['id']);

        $township = $this->townshipDataFormatter()($hole->township);

        return response()->json($township);
    }

    private function validateHoleOwnerShip($id): void
    {
        $holes_id = $this->getCompanyListHoles();

        abort_unless(in_array($id, $holes_id), 404);
    }

    public function hole(Hole $hole): JsonResponse
    {
        $this->validateHoleOwnerShip($hole['id']);

        return response()->json($this->holeFormatter()($hole));
    }

    private function holeFormatter(): Closure
    {
        return function ($hole): array {
            return [
                'sync_id' => $hole['id'],
                'name' => $hole['Name'],
                'utm_x' => $hole['GpsX'],
                'utm_y' => $hole['GpsY'],
                'utm_zone' => $hole['Zone'],
            ];
        };
    }

    public function holes(): JsonResponse
    {
        $holes_id = $this->getCompanyListHoles();

        abort_unless((bool)$holes_id, 404);

        $holes = Hole::query()->whereIn('id', $holes_id);

        $result = $holes->get()->map($this->holeFormatter());

        return response()->json($result);
    }

    public function owners(Hole $hole): JsonResponse
    {
        $this->validateHoleOwnerShip($hole['id']);

        $owners = Owner::query()
            ->with('hole')
            ->where('hid', $hole['id']);

        $result = $owners->get()
            ->map($this->ownerFormatter());

        return response()->json($result);
    }

    private function ownerFormatter(): Closure
    {
        return function ($owner) {
            return [
                'sync_id' => $owner['id'],
                'hole_id' => $owner->hole['id'],
                'name' => $owner->full_name,
                'mobile' => $owner->Mobile1,
            ];
        };
    }

    public function pieces(Hole $hole): JsonResponse
    {
        $this->validateHoleOwnerShip($hole['id']);

        $pieces = Piece::query()
            ->where('hole_id', $hole['id'])
            ->with(['product', 'hole']);

        $result = $pieces->get()
            ->map($this->pieceFormatter());

        return response()->json($result);
    }

    private function pieceFormatter(): Closure
    {
        return function ($piece) {
            return [
                'sync_id' => $piece['id'],
                'hole_id' => $piece->hole['id'],
                'owner_id' => $piece->owner['id'],
                'name' => $piece->Name,
                'product' => $piece->product->full_name,
                'grow_level' => $piece->level['title'] ?? 'مرحله تعیین نشده!',
                'area' => $piece->field,
                'location' => $piece->location,
            ];
        };
    }

    public function temp(Hole $hole, $date): JsonResponse
    {
        $this->validateHoleOwnerShip($hole['id']);

        $temps = HoleTemp::query()
            ->with('hole')
            ->where('hid', $hole['id'])
            ->whereDate('Date', $date)
            ->whereDate('Date', '>', $this->getCompanyDateLimit());

        $result = $temps->get()
            ->map($this->tempFormatter());

        return response()->json($result);
    }

    private function getCompanyDateLimit(): string
    {
        return $this->getCompany($this->getKey())['date_limit'] ?? now()->subMonths(3)->toDateTimeString(); //todo
    }

    private function tempFormatter(): Closure
    {
        return function ($temp) {
            return [
                'sync_id' => $temp['id'],
                'hole_id' => $temp->hole['id'],
                'value' => $temp['temp'],
                'created_at' => "{$temp['Date']} {$temp['Time']}",
                'updated_at' => "{$temp['Date']} {$temp['Time']}",
            ];
        };
    }

    public function wind(Hole $hole, $date): JsonResponse
    {
        $this->validateHoleOwnerShip($hole['id']);

        $winds = HoleWind::query()
            ->with('hole')
            ->where('hid', $hole['id'])
            ->whereDate('Date', $date)
            ->whereDate('Date', '>', $this->getCompanyDateLimit());

        $result = $winds->get()
            ->map($this->windFormatter());

        return response()->json($result);
    }

    private function windFormatter(): Closure
    {
        return function ($wind) {
            return [
                'sync_id' => $wind['id'],
                'hole_id' => $wind->hole['id'],
                'value' => $wind['windspeed'],
                'created_at' => "{$wind['Date']} {$wind['Time']}",
                'updated_at' => "{$wind['Date']} {$wind['Time']}",
            ];
        };
    }

    public function rotobat(Hole $hole, $date): JsonResponse
    {
        $this->validateHoleOwnerShip($hole['id']);

        $rotobats = HoleRotobat::query()
            ->with('hole')
            ->where('hid', $hole['id'])
            ->whereDate('Date', $date)
            ->whereDate('Date', '>', $this->getCompanyDateLimit());

        $result = $rotobats->get()
            ->map($this->rotobatFormatter());

        return response()->json($result);
    }

    private function rotobatFormatter(): Closure
    {
        return function ($rotobat) {
            return [
                'sync_id' => $rotobat['id'],
                'hole_id' => $rotobat->hole['id'],
                'value' => $rotobat['rotobat'],
                'created_at' => "{$rotobat['Date']} {$rotobat['Time']}",
                'updated_at' => "{$rotobat['Date']} {$rotobat['Time']}",
            ];
        };
    }

    public function date(Hole $hole, $date): JsonResponse
    {
        $this->validateHoleOwnerShip($hole['id']);

        $date_string = Carbon::parse($date)->toDateString();

        $result = [];

        $temp_query = HoleTemp::query()->where('hid', $hole['id'])->whereDate('Date', $date_string);
        $temp_min_record = $temp_query->orderBy('temp')->first();
        $temp_max_record = $temp_query->orderByDesc('temp')->first();
        $temp_min_value = $temp_min_record ? $temp_min_record['temp'] : null;
        $temp_max_value = $temp_max_record ? $temp_max_record['temp'] : null;
        $temp_min_datetime = $temp_min_record ? "{$temp_min_record['Date']} {$temp_min_record['Time']}" : null;
        $temp_max_datetime = $temp_max_record ? "{$temp_max_record['Date']} {$temp_max_record['Time']}" : null;

        $result['hole_id'] = $hole['id'];
        $result['sync_date'] = $date_string;
        $result['sum_temperature_low'] = TempRepository::sumNiazSarmaieTempInMinutes($hole['id']);
        $result['sum_temperature_0to7'] = TempRepository::sumSefrTaHaftTempInMinutes($hole['id']);
        $result['sum_temperature_high'] = TempRepository::sumHighTempEmsalInMinutes($hole['id']);
        $result['temperature_min'] = $temp_min_value;
        $result['temperature_max'] = $temp_max_value;
        $result['temperature_min_datetime'] = $temp_min_datetime;
        $result['temperature_max_datetime'] = $temp_max_datetime;

        if (Carbon::parse($date_string)->isToday()) {
            $forecast = $hole->forecast();
            $daily = $forecast['daily'] ?? null;
            $today = $daily[0] ?? null;
            $frostbite_probability = EmpiricalFrostbiteCalculator::calculate($hole, $date_string);


            $result['rain_probability'] = $today['pop'];
            $result['frostbite_probability'] = $frostbite_probability->hasError() ? $frostbite_probability->getErrorMessage() : $frostbite_probability->getValue()->getPossibility();
        }
        return response()->json($result);
    }
}
