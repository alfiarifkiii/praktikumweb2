<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mobil</title>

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
            width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h1{
            margin-bottom: 25px;
            text-align: center;
            color: #333;
        }

        label{
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input{
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        button{
            width: 100%;
            padding: 14px;
            background: #000;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover{
            background: #222;
        }

    </style>

</head>
<body>

    <div class="container">

        <h1>Edit Data Mobil</h1>

        <form action="/mobil/update/{{ $mobil->id }}" method="POST">

            @csrf
            @method('PUT')

            <label>Nama Mobil</label>
            <input type="text" name="nama_mobil" value="{{ $mobil->nama_mobil }}">

            <label>Merek</label>
            <input type="text" name="merek" value="{{ $mobil->merek }}">

            <label>Tahun</label>
            <input type="number" name="tahun" value="{{ $mobil->tahun }}">

            <label>Harga</label>
            <input type="number" name="harga" value="{{ $mobil->harga }}">

            <button type="submit">
                Update Data
            </button>

        </form>

    </div>

</body>
</html>