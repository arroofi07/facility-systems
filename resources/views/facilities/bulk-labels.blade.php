<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Label Fasilitas ({{ $facilities->count() }} item)</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: #f3f4f6;
            padding: 20px;
        }

        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        .no-print .info {
            color: #6b7280;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .no-print button {
            background: linear-gradient(to right, #10b981, #14b8a6);
            color: white;
            border: none;
            padding: 12px 32px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            margin: 0 8px;
        }

        .no-print button:hover {
            opacity: 0.9;
        }

        .no-print .back-btn {
            background: #6b7280;
        }

        .label-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 16px;
        }

        .label {
            width: 3in;
            height: 1.5in;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            page-break-inside: avoid;
        }

        .qr-code {
            flex-shrink: 0;
        }

        .qr-code svg {
            width: 80px;
            height: 80px;
        }

        .info {
            flex: 1;
            min-width: 0;
        }

        .info .code {
            font-size: 11px;
            font-weight: bold;
            color: #059669;
            font-family: 'Courier New', monospace;
            margin-bottom: 4px;
        }

        .info .name {
            font-size: 12px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .info .category {
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .info .location {
            font-size: 10px;
            color: #9ca3af;
        }

        .info .school {
            font-size: 8px;
            color: #d1d5db;
            margin-top: 4px;
            border-top: 1px solid #e5e7eb;
            padding-top: 4px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            margin-bottom: 16px;
            color: #9ca3af;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .no-print {
                display: none;
            }

            .label-container {
                justify-content: flex-start;
                gap: 10px;
            }

            .label {
                border: 1px solid #ccc;
                margin: 0;
                border-radius: 4px;
            }

            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <div class="info">
            Total: <strong>{{ $facilities->count() }}</strong> label fasilitas
        </div>
        <button onclick="window.print()">
            Cetak Label
        </button>
        <button class="back-btn" onclick="history.back();">
            Kembali
        </button>
    </div>

    @if($facilities->count() > 0)
    <div class="label-container">
        @foreach($facilities as $facility)
        <div class="label">
            <div class="qr-code">
                {!! $facility->qr_code_svg !!}
            </div>
            <div class="info">
                <div class="code">{{ $facility->qr_code }}</div>
                <div class="name">{{ $facility->name }}</div>
                <div class="category">{{ $facility->category->name }}</div>
                @if($facility->location)
                <div class="location">{{ $facility->location->code }}</div>
                @endif
                <div class="school">Fasilitas Sekolah</div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <p>Tidak ada fasilitas yang ditemukan</p>
    </div>
    @endif
</body>
</html>
