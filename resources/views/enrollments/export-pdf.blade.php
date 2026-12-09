<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Enrollment KursusKu</title>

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

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #312e81;
            color: white;
            padding: 9px 6px;
            border: 1px solid #444;
        }

        td {
            padding: 8px 6px;
            border: 1px solid #aaa;
        }

        tr:nth-child(even) {
            background: #f1f1f1;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h2>LAPORAN ENROLLMENT KURSUSKU</h2>

    <p class="subtitle">
        Dicetak pada: {{ $tanggal }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peserta</th>
                <th>Email Peserta</th>
                <th>Nama Kursus</th>
                <th>Status</th>
                <th>Tanggal Pendaftaran</th>
            </tr>
        </thead>

        <tbody>
            @forelse($enrollments as $index => $enrollment)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $enrollment->participant->name ?? '-' }}</td>
                    <td>{{ $enrollment->participant->email ?? '-' }}</td>
                    <td>{{ $enrollment->course->name ?? '-' }}</td>
                    <td>{{ ucfirst($enrollment->status) }}</td>
                    <td>
                        {{ $enrollment->created_at
                            ? $enrollment->created_at->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Tidak ada data enrollment.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Pendaftaran: {{ $enrollments->count() }}
    </div>

</body>
</html>
