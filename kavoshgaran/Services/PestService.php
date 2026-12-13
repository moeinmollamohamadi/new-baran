<?php

namespace Kavoshgaran\Services;

use App\Events\Schedule\PestCensusEnded;
use App\Events\Schedule\PestCensusStarted;
use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\HoleTemp;
use App\Models\Owner;
use App\Models\Pest;
use App\Models\PestGDDHistory;
use App\Models\PestPossibilityHistory;
use App\Models\PestProduct;
use App\Models\PestReport;
use App\Models\PestSumGDD;
use App\Models\Piece;
use App\Models\Product;
use DateTimeImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Kavoshgaran\Notification\NotificationMaker;

class PestService
{
    private static function firePestCensusEndedEvents()
    {

        $those_ends = DB::table('pest_product')
            ->whereDate('census_end', '<', date('Y-m-d'))
            ->whereDate('census_start', '>', date('Y-m-d'))
            ->where('at_census', 1)
            ->get(['pest_id', 'product_id'])
            ->toArray();

        foreach ($those_ends as $pest) event(new PestCensusEnded($pest['pest_id'], $pest['product_id'], new DateTimeImmutable('now')));
    }

    private static function firePestCensusStartedEvents()
    {

        $those_start = DB::table('pest_product')
            ->whereDate('census_end', '>=', date('Y-m-d'))
            ->whereDate('census_start', '<=', date('Y-m-d'))
            ->where('at_census', 0)
            ->get(['pest_id', 'product_id'])
            ->toArray();

        foreach ($those_start as $pest) event(new PestCensusStarted($pest['pest_id'], $pest['product_id'], new DateTimeImmutable('now')));
    }

    public static function firePestCensusEvents()
    {
        self::firePestCensusEndedEvents();
        self::firePestCensusStartedEvents();
    }

    public static function calculateGddDaily()
    {
        $activated = DB::table('pest_product')
            ->whereDate('census_end', '>=', date('Y-m-d'))
            ->whereDate('census_start', '<=', date('Y-m-d'))
            ->get();

        foreach ($activated as $a) {

            $pest = Pest::query()->find($a['pest_id']);
            $pieces = Piece::query()->where('product_id', $a['product_id'])->get();

            foreach ($pieces as $piece) {

                $is_calc = PestSumGDD::query()
                    ->where('hole_id', $piece['hole_id'])
                    ->where('product_id', $piece['product_id'])
                    ->where('pest_id', $pest['id'])
                    ->whereDate('last_date', date('Y-m-d'))
                    ->exists();

                if ($is_calc) continue;

                $gdd = PestService::dateGDD($pest, $piece, date('Y-m-d'));

                PestSumGDD::query()
                    ->where('hole_id', $piece['hole_id'])
                    ->where('product_id', $piece['product_id'])
                    ->where('pest_id', $pest['id'])
                    ->increment('gdd', $gdd);

                PestSumGDD::query()
                    ->where('hole_id', $piece['hole_id'])
                    ->where('product_id', $piece['product_id'])
                    ->where('pest_id', $pest['id'])
                    ->update(['last_date', date('Y-m-d')]);
            }
        }
    }

    public static function dateGDD(Model $pest, Model $piece, string $date): float
    {
        $cached = PestGDDHistory::query()
            ->where('hole_id', $piece['hole_id'])
            ->where('product_id', $piece['product_id'])
            ->where('pest_id', $pest['id'])
            ->whereDate('date', $date)
            ->value('gdd');

        if ($cached) return $cached;

        $max = HoleTemp::getDateHoleMaxTemp($piece['hole_id'], $date);
        $min = HoleTemp::getDateHoleMinTemp($piece['hole_id'], $date);

        $gdd = $pest->calculateGDD($piece['product_id'], $max, $min);

        PestGDDHistory::query()
            ->create([
                'date' => $date,
                'hole_id' => $piece['hole_id'],
                'product_id' => $piece['product_id'],
                'pest_id' => $pest['id'],
                'gdd' => $gdd,
            ]);

        return $gdd;
    }

    public static function addJahadReport(Model $pest, Model $product, $lat, $lng, $effective_radius, $occurs_date)
    {
        return self::addReport($pest, $product, 'JAHAD_REPORT_PEST', $lat, $lng, $effective_radius, $occurs_date, [

        ]);
    }

    public static function addAgriculReportPiece(Model $pest, Model $product, Model $agricul, Model $piece, $lat, $lng, $occurs_date)
    {
        $save=self::addReport($pest, $product, 'AGRICUL_REPORT_PIECE', $lat, $lng, 10_000, $occurs_date, [
            'piece_id' => $piece->id,
            'agricul_id' => $agricul->id,
            'hole_id' => $piece->hole->id,
        ], $agricul->user->id);

        if ($save){
            $pest_pro= PestProduct::query()->where('product_id', $product->id)->first();
            self::SendNotifToAgriculAndOwner($pest_pro,$piece,$pest);
        }

        return $save;

    }

    public static function addOwnerReportPiece(Model $pest, Model $product, Model $owner, Model $piece, $lat, $lng, $occurs_date)
    {
        $save=self::addReport($pest, $product, 'OWNER_REPORT_PIECE', $lat, $lng, 10_000, $occurs_date, [
            'piece_id' => $piece->id,
            'owner_id' => $owner->id,
            'hole_id' => $piece->hole->id,
        ], $owner->user->id);
        if ($save){
            $pest_pro= PestProduct::query()->where('product_id', $product->id)->first();
            self::SendNotifToOwner($pest_pro,$piece,$pest);

        }

        return $save;
    }

    public static function addReport(Model $pest, Model $product, $obj_type, $lat, $lng, $effective_radius, $occurs_date, $obj_details = [], $user_id = null)
    {
        return PestReport::query()
            ->create([
                'pest_id' => $pest->id,
                'product_id' => $product->id,
                'user_id' => $user_id,
                'object_type' => $obj_type,
                'object_details' => $obj_details ?? [],
                'latitude' => $lat,
                'longitude' => $lng,
                'effective_radius' => $effective_radius,
                'occurs_date' => $occurs_date
            ]);
    }

    /**
     * @param Piece $piece
     * @param string $date
     * @return array
     */
    public static function getPossibilities(Piece $piece, $date): array
    {
        // add cache
        $date = Carbon::parse($date);
        $year = $date->year;
        $pest_products = PestProduct::query()->where('product_id', $piece['product_id'])->get();

        $possibilities = [];

        foreach ($pest_products as $pest_product) {

            $possibilities[] = ['pest' => $pest_product->pest->toArray(), 'possibility' => self::getPestProductPossibility($pest_product, $piece, $date)];
        }

        return $possibilities;
    }

    public static function getPestProductPossibility(PestProduct $pest_product, Piece $piece, $date)
    {
        $date = Carbon::parse($date);
        $year = $date->year;

        $history = PestPossibilityHistory::query()
            ->where('hole_id', $piece['hole_id'])
            ->where('pest_id', $pest_product['pest_id'])
            ->where('product_id', $pest_product['product_id'])
            ->whereDate('date', $date->toDateString())
            ->value('possibility');

        if ($history) return $history;


        $possibility = self::getPestProductReportPossibility($pest_product, $piece, $date);

        $sum_gdd = PestGDDHistory::query()
            ->where('hole_id', $piece['hole_id'])
            ->where('pest_id', $pest_product['pest_id'])
            ->where('product_id', $pest_product['product_id'])
            ->whereBetween('date', [Carbon::parse($pest_product->census_start)->year($year)->toDateString(), $date->toDateString()])
            ->sum('gdd');

        if ($sum_gdd >= $pest_product['peak_1']) $possibility += 0.30;

//        $possibility = max(0.05, min(0.9, $possibility));

        if (!$date->isCurrentDay())
            PestPossibilityHistory::query()
                ->create([
                    'hole_id' => $piece['hole_id'],
                    'pest_id' => $pest_product['pest_id'],
                    'product_id' => $pest_product['product_id'],
                    'date' => $date->toDateString(),
                    'possibility' => $possibility,
                ]);

        return $possibility;
    }

    public static function getPestProductReportPossibility(PestProduct $pest_product, Piece $piece, $date)
    {
        $date = Carbon::parse($date);
        $possibility = 0;

        $last_year_report = PestReport::query()
            ->where('product_id', $piece['product_id'])
            ->where('pest_id', $pest_product['pest_id'])
            ->whereBetween('occurs_date', [$date->copy()->subYear()->subDays(5)->toDateString(), $date->copy()->subYear()->addDays(5)->toDateString()])
            ->whereInRange($piece->location->latitude, $piece->location->longitude)
            ->exists();

        if ($last_year_report) $possibility += 0.10;

       $owner_count_like= PestReport::query()
            ->where('product_id', $piece['product_id'])
            ->where('pest_id', $pest_product['pest_id'])
            ->where('object_type', 'OWNER_REPORT_PIECE')
            ->whereBetween('occurs_date', [$date->copy()->subDays(5)->toDateString(), $date->copy()->toDateString()])
            ->whereInDistance($piece->location->latitude, $piece->location->longitude, 5_000)
            ->count();

        $possibility += 0.05 * $owner_count_like;

        $agricul_report = PestReport::query()
            ->where('product_id', $piece['product_id'])
            ->where('pest_id', $pest_product['pest_id'])
            ->where('object_type', 'AGRICUL_REPORT_PIECE')
            ->whereBetween('occurs_date', [$date->copy()->subDays(5)->toDateString(), $date->copy()->toDateString()])
            ->whereInDistance($piece->location->latitude, $piece->location->longitude, 5_000)
            ->exists();


        if ($agricul_report) $possibility += 0.25;

        return max(0.05, min(0.9, $possibility));
    }
    public static function SendNotifToOwner(PestProduct $pest_product, Piece $piece, Model $pest)
    {
        $hole=$piece->hole;

        $Possibility= self::getPestProductPossibility($pest_product,$piece,now());
        $txt='با تائید آفت ';
        $txt.=$pest->name;
        $txt.=' توسط کشاورز احتمال طغیان ';
        $txt.=$Possibility*100;
        $txt.='%';

        foreach ($hole->owners as $owner)
            NotificationMaker::make($owner->user->id, 3001, $txt)->register();

    }
    public static function SendNotifToAgriculAndOwner(PestProduct $pest_product, Piece $piece, Model $pest)
    {
        $hole=$piece->hole;
        $Possibility= self::getPestProductPossibility($pest_product,$piece,now());

        $agriculs=Agricul::query()
            ->whereIn('id', Agrihole::query()->where('hid', $hole->id)
                ->pluck('agid'))->get();

        $txt='با تائید آفت ';
        $txt.=$pest->name;
        $txt.=' توسط کارشناس احتمال طغیان ';
        $txt.=$Possibility*100;
        $txt.='%';

        foreach ($agriculs as $agricul)
            NotificationMaker::make($agricul->user->id, 3004, $txt)->register();

        foreach ($hole->owners as $owner)
            NotificationMaker::make($owner->user->id, 3001, $txt)->register();


    }
}
