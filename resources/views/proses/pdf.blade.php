<!-- resources/views/proses/pdf.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Proses</title>
    <style>
        /* Tambahkan CSS untuk styling PDF */
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Data Proses</h1>
    <table>
        <thead>
            <tr>
                <th>NO.</th>
                <th>MODEL</th>
                <th>NO. ASSY</th>
                <th>NAMA ASSY</th>
                <th>NO. SUB PART</th>
                <th>NAMA SUB PART</th>
                <th>MESIN</th>
                <th>NOPROS</th>
                <th>PROSES</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($proses as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ ucfirst($item->models ? $item->models->nama : '') }}</td>
                    <td>{{ ucfirst($item->part ? $item->part->no_part : '') }}</td>
                    <td>{{ ucfirst($item->part ? $item->part->namapart : '') }}</td>
                    <td>{{ ucfirst($item->subpart ? $item->subpart->nomor : '') }}</td>
                    <td>{{ ucfirst($item->subpart ? $item->subpart->nama : '') }}</td>
                    <td>{{ $item->mesin }}</td>
                    <td>{{ $item->nopros }}</td>
                    <td>{{ $item->proses }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>