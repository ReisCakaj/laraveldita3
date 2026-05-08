<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ndrysho Produktin: {{ $product['emri']}}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-back:hover {
            background-color: #0056b3;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <a href="{{ route('products.index')}}" class="btn-back">kthehu te lista</a>
    <h1>
        Ndrysho Produktin:
    </h1>
    <form action="{{ route('products.update', $product['id']) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="emri">Emri i Produktit:</label>
            <input type="text" id="emri" name="emri" value="{{ $product['emri'] }}" required>
        </div>
        <div class="form-group">
            <label for="cmimi">Çmimi i Produktit:</label>
            <input type="number" id="cmimi" name="cmimi" step="0.01" value="{{ $product['cmimi'] }}" required>
        </div>
        <div class="form-group">
            <label for="foto">URL e Fotos:</label>
            <input type="text" id="foto" name="foto" value="{{ $product['foto'] }}" required placeholder="Vendosni URL-në e fotos së produktit">
        </div>
        <button type="submit">Ndrysho Produktin</button>
    </form>
</body>
</html>