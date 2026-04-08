<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mata Kuliah</title>
</head>
<body>
    <h1>Daftar Mata Kuliah</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Kode Matkul</th>
                <th>Nama Matkul</th>
                <th>Prodi</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_matkul as $m)
            <tr>
                <td>{{ $m->kode_matkul }}</td>
                <td>{{ $m->nama_matkul }}</td>
                <td>{{ $m->prodi }}</td>
                <td>{{ $m->keterangan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>