<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Participant KursusKu</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            color: #312e81;
            font-size: 18px;
            margin: 0 0 8px;
        }

        .header p {
            margin: 3px 0;
            color: #4b5563;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background-color: #312e81;
            color: #ffffff;
            padding: 9px 6px;
            border: 1px solid #4338ca;
            text-align: center;
        }

        tbody td {
            padding: 8px 6px;
            border: 1px solid #d1d5db;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 18px;
            text-align: right;
            font-size: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>LAPORAN DATA PESERTA KURSUSKU</h2>
        <p>Laporan Data Peserta KursusKu</p>
        <p>Tanggal Cetak: {{ $tanggal }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="23%">Nama Peserta</th>
                <th width="27%">Email</th>
                <th width="19%">Nomor Telepon</th>
                <th width="25%">Tanggal Terdaftar</th>
            </tr>
        </thead>

        <tbody>
            @foreach($participants as $participant)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $participant->name ?? '-' }}</td>
                    <td>{{ $participant->email ?? '-' }}</td>
                    <td class="center">{{ $participant->phone ?? '-' }}</td>
                    <td class="center">
                        {{ $participant->created_at
                            ? $participant->created_at->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                </tr>
            @endforeach

            @if($participants->isEmpty())
                <tr>
                    <td colspan="5" class="center">
                        Tidak ada data peserta.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Total Peserta: {{ $participants->count() }}
    </div>

</body>
</html>
