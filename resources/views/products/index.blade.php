<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 24px;
        }

        .btn-create {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 16px;
            background: #3490dc;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.2s ease;
        }

        .btn-create:hover {
            background: #2779bd;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: #fff;
            border: 1px solid #e0e6ed;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 18px;
            text-align: center;
        }

        .product-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .product-card h2 {
            margin: 0 0 10px;
            font-size: 1.2rem;
            color: #1f2937;
        }

        .product-card p {
            margin: 0 0 16px;
            color: #555;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-edit,
        .btn-delete {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .btn-edit {
            background: #38a169;
        }

        .btn-edit:hover {
            background: #2f855a;
        }

        .btn-delete {
            background: #e53e3e;
        }

        .btn-delete:hover {
            background: #c53030;
        }

        .delete-form {
            display: inline-block;
            margin: 0;
        }
    </style>
</head>
<body>
    <h1>Lista E Produkteve</h1>
    <a href="{{route('products.create')}}" class="btn-create">Shto Produktin</a>
    <div class="products-grid">
        @foreach($products as $product)
            <div class="product-card">
                <img src="{{ $product['foto'] }}" alt="{{ $product['emri'] }}" class="product-image">
                <h2>{{ $product['emri'] }}</h2>
                <p>Çmimi: {{ $product['cmimi'] }} €</p>
                <div class="actions">
                    <a href="{{ route('products.edit', $product['id']) }}" class="btn-edit">Edito</a>
                    <form action="{{ route('products.destroy', $product['id']) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Fshij</button>
                    </form>

                </div>
            </div>
        @endforeach
    </div>
</body>
</html>