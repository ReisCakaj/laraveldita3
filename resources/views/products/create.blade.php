<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            .btn-back { display: inline-block; margin-bottom: 20px; padding: 10px 15px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px; }
            .form-group { margin-bottom: 15px; }
            label { display: block; margin-bottom: 5px; }
            input { width: 100%; padding: 8px; box-sizing: border-box; }
            button { padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
            button:hover { background-color: #218838; }
        </style>
</head>
<body>
    <a href="{{ route('products.index') }}" class="btn-back">Kthehu te lista</a>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="emri">Emri i Produktit:</label>
            <input type="text" id="emri" name="emri" required>
        </div>
        <div class="form-group">
            <label for="cmimi">Çmimi i Produktit:</label>
            <input type="number" id="cmimi" name="cmimi" step="0.01" required>
        </div>
        <div class="form-group">
            <label for="foto">URL e Fotos:</label>
            <input type="text" id="foto" name="foto" required placeholder="Vendosni URL-në e fotos së produktit">
        </div>
        <button type="submit">Shto Produktin</button>
    </form>
</body>
</html>