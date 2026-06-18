<?php

namespace App\Http\ViewComposers;

use App\Models\Mou;
use Illuminate\View\View;

class DashboardComposer
{
    public function compose(View $view)
    {
        try {
            $mouAkanBerakhir = Mou::where('tanggal_berakhir', '<=', now()->addDays(30))
                ->where('tanggal_berakhir', '>=', now())
                ->count();

            $mouSegeraBerakhir = Mou::with('dudi')
                ->where('tanggal_berakhir', '>=', now())
                ->where('tanggal_berakhir', '<=', now()->addDays(30))
                ->orderBy('tanggal_berakhir')
                ->take(5)
                ->get();

            $view->with('mouAkanBerakhir', $mouAkanBerakhir)
                 ->with('mouSegeraBerakhir', $mouSegeraBerakhir);
        } catch (\Exception $e) {
            $view->with('mouAkanBerakhir', 0)
                 ->with('mouSegeraBerakhir', collect());
        }
    }
}
