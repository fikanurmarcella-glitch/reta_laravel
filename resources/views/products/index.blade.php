<!DOCTYPE html>
<html>
<head>
    <title>Data Product</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f4f4;
            padding: 30px;
        }

        .container{
            width: 900px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        h1{
            color: #333;
        }

        .btn{
            background: blue;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td{
            border: 1px solid #ddd;
            padding: 10px;
        }

        table th{
            background: #007bff;
            color: white;
        }

        .edit{
            background: orange;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        .delete{
            background: red;
            color: white;
            border: none;
            padding: 7px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        form{
            display: inline;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Data Product</h1>

    <a href="/products/create" class="btn">
        Tambah Product
    </a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $product->name }}</td>
            <td>Rp {{ $product->price }}</td>
            <td>{{ $product->description }}</td>

            <td>
                <a href="/products/{{ $product->id }}/edit" class="edit">
                    Edit
                </a>

                <form action="/products/{{ $product->id }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="delete">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>