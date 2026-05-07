<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>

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
            background: orange;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Edit Product</h1>

    <form action="/products/{{ $product->id }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $product->name }}">

        <input type="number" name="price" value="{{ $product->price }}">

        <textarea name="description">{{ $product->description }}</textarea>

        <button type="submit">
            Update
        </button>
    </form>

</div>

</body>
</html>