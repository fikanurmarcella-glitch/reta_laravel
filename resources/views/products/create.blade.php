<!DOCTYPE html>
<html>
<head>
    <title>Tambah Product</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f4f4;
            padding: 30px;
        }

        .container{
            width: 500px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        input,
        textarea{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        button{
            background: green;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        a{
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Tambah Product</h1>

    <form action="/products" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Nama Product">

        <input type="number" name="price" placeholder="Harga">

        <textarea name="description" placeholder="Deskripsi"></textarea>

        <button type="submit">
            Simpan
        </button>
    </form>

</div>

</body>
</html>