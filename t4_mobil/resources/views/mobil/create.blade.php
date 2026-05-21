<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mobil</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background: #f4f7fc;
            padding: 40px;
        }

        .container{
            width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h1{
            margin-bottom: 25px;
            color: #333;
            text-align: center;
        }

        label{
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        input{
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }

        input:focus{
            border-color: #2563eb;
        }

            button{
            width: 100%;
            padding: 14px;
            background: #1f08cb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

            button:hover{
            background: #222;
        }

       

    </style>

</head>
<body>

    <div class="container">

        <h1>Tambah Data Mobil</h1>

        <form action="/mobil/store" method="POST">

            @csrf

            <label>Nama Mobil</label>
            <input type="text" name="nama_mobil" placeholder="Masukkan nama mobil">

            <label>Merek</label>
            <input type="text" name="merek" placeholder="Masukkan merek mobil">

            <label>Tahun</label>
            <input type="number" name="tahun" placeholder="Masukkan tahun mobil">

            <label>Harga</label>
            <input type="number" name="harga" placeholder="Masukkan harga mobil">

            <button type="submit">
                Simpan Data
            </button>

        </form>

      

    </div>

</body>
</html>