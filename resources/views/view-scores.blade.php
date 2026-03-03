<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Score Siswa</title>
    <style>
        table { width: 50%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Daftar Nilai Siswa</h2>
    <table>
        <tr>
            <th>NIS</th>
            <th>Nama</th>
            <th>Tugas</th>
            <th>UTS</th>
            <th>UAS</th>
        </tr>
        @foreach ($data as $score)
        <tr>
            <td>{{ $score->nis }}</td>
            <td>{{ $score->nama }}</td>
            <td>{{ $score->tugas }}</td>
            <td>{{ $score->uts }}</td>
            <td>{{ $score->uas }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>