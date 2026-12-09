<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Course KursusKu</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .tanggal {
            text-align: center;
            margin-bottom: 20px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #202b50;
            color: white;
            padding: 9px 5px;
        }

        td {
            border: 1px solid #ccc;
            padding: 7px 5px;
        }

        tr:nth-child(even) {
            background: #f1f3f9;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
            color: #555;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA COURSE KURSUSKU</h2>

    <div class="tanggal">
        Dicetak pada: {{ $tanggal }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Kursus</th>
                <th>Biaya</th>
                <th>Kuota</th>
                <th>Tanggal Mulai</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($courses as $index => $course)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                    <td>{{ $course->quota }}</td>
                    <td>{{ $course->start_date }}</td>
                    <td>{{ ucfirst($course->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">
                        Tidak ada data kursus.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total data: {{ $courses->count() }} kursus
    </div>

</body>
</html>
