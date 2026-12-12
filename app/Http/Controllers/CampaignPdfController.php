<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Barryvdh\DomPDF\Facade\Pdf;

class CampaignPdfController extends Controller
{
    public function export()
    {
        $campaigns = Campaign::all();

        $pdf = Pdf::loadView('admin.campaign.pdf', compact('campaigns'));

        return $pdf->download('laporan-campaign.pdf');
    }
}