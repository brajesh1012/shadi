<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BiodataController extends Controller
{
    public function generatePdf(Request $request)
    {
        $profileId = $request->get('profile_id');

        // ── When you have a Profile model, replace this with: ──
        // $profile = Profile::findOrFail($profileId);

        // ── DUMMY DATA for testing ──
        $profile = (object)[
            'name'               => 'Priya Vaishnav',
            'gender'             => 'Female',
            'marital_status'     => 'Unmarried',
            'dob'                => '2000-01-15',
            'height'             => "5'3\"",
            'complexion'         => 'Fair',
            'education'          => 'B.Sc',
            'occupation'         => 'Not working currently',
            'gotra'              => 'Kashyap',
            'father_name'        => 'Alendra Goswami',
            'father_occupation'  => 'Farmer',
            'mother_name'        => 'Vinita Goswami',
            'mother_occupation'  => 'Housewife',
            'brothers'           => '01 (Married)',
            'sisters'            => '01 (Married)',
            'city'               => 'Prayagraj',
            'state'              => 'U.P',
            'contact'            => '74055 04115',
            'partner_preference' => 'Looking for an educated partner from samaj with good values.',
            'photo'              => null,
        ];

        $pdf = Pdf::loadView('admin.biodata_pdf', compact('profile'))
                  ->setPaper('a4', 'portrait')
                  ->setOptions([
    'defaultFont'          => 'DejaVu Sans',
    'isHtml5ParserEnabled' => true,
    'isRemoteEnabled'      => true,
    'enable_php'           => true,
    'dpi'                  => 150,
    'chroot'               => public_path(), // ← NEW
]);

        $filename = 'biodata_' . str_replace(' ', '_', $profile->name) . '_' . now()->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }
}