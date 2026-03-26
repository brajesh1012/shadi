<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Biodata — {{ $profile->name ?? 'Profile' }}</title>
    <?php
        $fontRegular = public_path('fonts/Poppins-Regular.ttf');
        $fontBold    = public_path('fonts/Poppins-Bold.ttf');

        // Download fonts if not already present
        if (!file_exists($fontRegular)) {
            file_put_contents($fontRegular, file_get_contents(
                'https://github.com/google/fonts/raw/main/ofl/poppins/Poppins-Regular.ttf'
            ));
        }
        if (!file_exists($fontBold)) {
            file_put_contents($fontBold, file_get_contents(
                'https://github.com/google/fonts/raw/main/ofl/poppins/Poppins-Bold.ttf'
            ));
        }
    ?>
    <style>

        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: normal;
            src: url('<?php echo $fontRegular; ?>') format('truetype');
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: bold;
            src: url('<?php echo $fontBold; ?>') format('truetype');
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', 'DejaVu Sans', sans-serif;
            background: #fff;
            color: #000;
            font-size: 13px;
        }

        .outer-border {
    border: 6px solid #C0392B;
    margin: 10px auto;
    padding: 4px;
    min-height: 97vh;
    width: 50%;        /* ← ADD THIS */
}
        .inner-border {
            border: 2px solid #D4AF37;
            padding: 16px;
            min-height: calc(97vh - 20px);
            position: relative;
        }

        /* ── HEADER ── */
        .header {
            text-align: center;
            border-bottom: 2px solid #D4AF37;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .shri-ganesh {
            font-size: 15px;
            color: #8B0000;
            font-weight: bold;
            border: 1px solid #C0392B;
            display: inline-block;
            padding: 4px 20px;
            border-radius: 4px;
            margin-bottom: 6px;
            letter-spacing: 1px;
        }
        .main-title {
            font-size: 26px;
            font-weight: bold;
            color: #1a0099;
            letter-spacing: 2px;
            margin: 6px 0;
        }
        .samaj-name {
            font-size: 13px;
            color: #8B0000;
            font-weight: bold;
            letter-spacing: 1px;
        }

        /* ── LAYOUT ── */
        .content-area { display: table; width: 100%; margin-top: 14px; }
        .left-col  { display: table-cell; width: 58%; vertical-align: top; padding-right: 14px; }
        .right-col { display: table-cell; width: 42%; vertical-align: top; }

        /* ── DETAIL ROWS ── */
        .detail-row   { display: table; width: 100%; margin-bottom: 9px; }
        .detail-label { display: table-cell; font-weight: bold; color: #000; font-size: 13.5px; width: 44%; vertical-align: top; }
        .detail-value { display: table-cell; font-weight: bold; color: #000; font-size: 13.5px; vertical-align: top; }

        .section-heading { font-size: 15px; font-weight: bold; color: #C0392B; margin: 14px 0 9px; letter-spacing: 0.5px; }

        /* ── PHOTO ── */
        .photo-box { width: 180px; height: 210px; border: 3px solid #C0392B; border-radius: 4px; overflow: hidden; margin: 0 auto 12px; }
        .photo-box img { width: 180px; height: 210px; }

        /* ── BOXES ── */
        .disclaimer-box { border: 1.5px solid #C0392B; border-radius: 4px; padding: 8px 10px; font-size: 10.5px; color: #333; margin-top: 10px; line-height: 1.8; text-align: justify; }

        /* ── DIVIDERS ── */
        .gold-divider   { border: none; border-top: 2px solid #D4AF37; margin: 14px 0; }

        /* ── CONTACT ── */
        .contact-strip { background: #8B0000; color: #fff; text-align: center; padding: 10px; border-radius: 4px; margin-top: 14px; font-size: 18px; font-weight: bold; letter-spacing: 2px; }

        /* ── SOCIAL ── */
        .social-icon { display: inline-block; width: 32px; height: 32px; border-radius: 6px; line-height: 32px; font-weight: bold; font-size: 14px; margin: 0 4px; color: #fff; text-align: center; }
        .fb { background: #3b5998; }
        .ig { background: #e1306c; }
        .wa { background: #25d366; }

        /* ── FOOTER ── */
        .page-footer { text-align: center; font-size: 10px; color: #888; margin-top: 16px; border-top: 1px solid #eee; padding-top: 8px; }

        /* ── CORNERS ── */
        .corner    { position: absolute; font-size: 22px; color: #C0392B; line-height: 1; }
        .corner-tl { top: 4px;    left: 4px;  }
        .corner-tr { top: 4px;    right: 4px; }
        .corner-bl { bottom: 4px; left: 4px;  }
        .corner-br { bottom: 4px; right: 4px; }

    </style>
</head>
<body>

<div class="outer-border">
<div class="inner-border">

    <span class="corner corner-tl">❧</span>
    <span class="corner corner-tr">❧</span>
    <span class="corner corner-bl">❧</span>
    <span class="corner corner-br">❧</span>

    {{-- HEADER --}}
    <div class="header">
        <div class="shri-ganesh">|| Shri Ganeshay Namah ||</div>
        <div class="main-title">Yuvak / Yuvati Ka Biodata</div>
        <div class="samaj-name">Bairagi Vaishnav Samaj Matrimonial</div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="content-area">

        {{-- LEFT --}}
        <div class="left-col">

            <div class="detail-row">
                <div class="detail-label">Gender :</div>
                <div class="detail-value">{{ $profile->gender ?? 'Female' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Marital Status :</div>
                <div class="detail-value">{{ $profile->marital_status ?? 'Unmarried' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Date of Birth :</div>
                <div class="detail-value">{{ isset($profile->dob) ? \Carbon\Carbon::parse($profile->dob)->format('d/m/Y') : '01/01/2000' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Age :</div>
                <div class="detail-value">{{ isset($profile->dob) ? \Carbon\Carbon::parse($profile->dob)->age : '25' }} Years</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Height :</div>
                <div class="detail-value">{{ $profile->height ?? "5'4\"" }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Complexion :</div>
                <div class="detail-value">{{ $profile->complexion ?? 'Fair' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Education :</div>
                <div class="detail-value">{{ $profile->education ?? 'B.Sc' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Occupation :</div>
                <div class="detail-value">{{ $profile->occupation ?? 'Not working currently' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Gotra :</div>
                <div class="detail-value">{{ $profile->gotra ?? 'Kashyap' }}</div>
            </div>

            <hr class="gold-divider">
            <div class="section-heading">Family Details :</div>

            <div class="detail-row">
                <div class="detail-label">Father's Name :</div>
                <div class="detail-value">{{ $profile->father_name ?? 'Ramesh Vaishnav' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Father's Occupation :</div>
                <div class="detail-value">{{ $profile->father_occupation ?? 'Farmer' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Mother's Name :</div>
                <div class="detail-value">{{ $profile->mother_name ?? 'Sunita Vaishnav' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Mother's Occupation :</div>
                <div class="detail-value">{{ $profile->mother_occupation ?? 'Housewife' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Brother :</div>
                <div class="detail-value">{{ $profile->brothers ?? '01 (Married)' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Sister :</div>
                <div class="detail-value">{{ $profile->sisters ?? '01 (Married)' }}</div>
            </div>

            <hr class="gold-divider">

            <div class="detail-row">
                <div class="detail-label" style="color:#1a0099;font-size:15px;">Address :</div>
                <div class="detail-value" style="color:#C0392B;font-size:15px;font-weight:bold;">
                    {{ $profile->city ?? 'Indore' }}, {{ $profile->state ?? 'M.P' }}
                </div>
            </div>

        </div>

        {{-- RIGHT --}}
        <div class="right-col">

            <div class="photo-box">
                <img src="<?php echo public_path('photo.jpeg'); ?>"
                width="180" height="210" alt="Profile Photo">
            </div>

            <div class="disclaimer-box">
                Jo bhi jankari yahan di gayi hai, wo parivar dwara khud bheji gayi hai aur iske liye parivar khud jimmedar rahega. Yadi koi parivar galat jankari bhejta hai to uske liye samaj ka koi vyakti jimmedar nahi hoga.
            </div>

            @if(!empty($profile->partner_preference))
            <div class="disclaimer-box" style="margin-top:10px; border-color:#D4AF37;">
                <strong style="color:#8B0000;">Partner Preference:</strong><br>
                {{ $profile->partner_preference }}
            </div>
            @endif

        </div>
    </div>

    {{-- BOTTOM NOTE --}}
    <div style="font-size:10.5px; color:#333; text-align:center; margin-top:12px; line-height:1.8; border-top:1px dashed #D4AF37; padding-top:8px;">
        Yeh kewal ek group hai, yeh koi marriage bureau nahi hai. Logo ko sirf sagaai karne mein madad ki jaati hai.
        Samaj mein jab aap kisi bhi vyakti se vivah karte hain to unke liye samaj ka koi bhi vyakti jimmedar nahi hoga.
        Aap apni marzi se sab kuch jaanch ki jankari lekar hi vivah karein.
    </div>

    {{-- CONTACT --}}
    <div class="contact-strip">
        📱 {{ $profile->contact ?? '74055 04115' }}
    </div>

   

    {{-- FOOTER --}}
    <div class="page-footer">
        Generated by Bairagi Vaishnav Samaj Matrimonial Portal &nbsp;|&nbsp; {{ now()->format('d M Y') }}
    </div>

</div>
</div>

</body>
</html>