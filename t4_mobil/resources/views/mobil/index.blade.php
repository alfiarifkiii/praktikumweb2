<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mobil</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background: #f1f1f1;
            padding: 40px;
        }

        .container{
            width: 90%;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h1{
            margin-bottom: 25px;
            color: #333;
            font-size: 55px;
        }

        .btn{
            display: inline-block;
            background: #1f08cb;
            color: white;
            padding: 14px 24px;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 25px;
            transition: 0.3s;
            font-size: 20px;
        }

        .btn:hover{
            background: #222;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 15px;
        }

        table th{
            background: #1f08cb;
            color: white;
            padding: 18px;
            text-align: center;
            font-size: 22px;
        }

        table td{
            padding: 18px;
            border-bottom: 1px solid #ddd;
            text-align: center;
            font-size: 20px;
        }

        table tr:hover{
            background: #f5f5f5;
        }

        .btn-edit{
            background: #1f08cb;
            color: white;
            width: 90px;
            height: 45px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-edit:hover{
            background: #222;
        }

        .btn-delete{
            background: #444;
            color: white;
            width: 90px;
            height: 45px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-delete:hover{
            background: #666;
        }

        .empty{
            text-align: center;
            color: gray;
            padding: 25px;
        }

        .action{
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
        }

    </style>

</head>
<body>

    <div class="container">

        <h1>Data Mobil</h1>

        <a href="/mobil/create" class="btn">
            + Tambah Mobil
        </a>

        <table>

            <tr>
                <th>No</th>
                <th>Nama Mobil</th>
                <th>Merek</th>
                <th>Tahun</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>

            @forelse($mobils as $mobil)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $mobil->nama_mobil }}</td>

                <td>{{ $mobil->merek }}</td>

                <td>{{ $mobil->tahun }}</td>

                <td>
                    Rp {{ number_format($mobil->harga,0,',','.') }}
                </td>

                <td>

                    <div class="action">

                        <a href="/mobil/edit/{{ $mobil->id }}" class="btn-edit">
                            Edit
                        </a>

                       <form action="/mobil/delete/{{ $mobil->id }}" method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">
                                Hapus
                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="6" class="empty">
                    Data mobil masih kosong
                </td>
            </tr>

            @endforelse

        </table>

    </div>

</body>
</html>