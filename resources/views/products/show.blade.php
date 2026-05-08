<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #0f172a;
            --surface: #111827;
            --surface-2: #1f2937;
            --accent: #38bdf8;
            --accent-strong: #60a5fa;
            --text: #e5e7eb;
            --muted: #9ca3af;
            --danger: #fb7185;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.15), transparent 35%),
                        linear-gradient(180deg, #020617 0%, #0b1224 100%);
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .btn-back {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            text-decoration: none;
            color: var(--text);
            background: rgba(15, 23, 42, 0.9);
            padding: 0.75rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.18);
            transition: transform 0.2s ease, background 0.2s ease;
            font-size: 0.95rem;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.2);
        }

        .btn-back:hover {
            transform: translateY(-1px);
            background: rgba(30, 41, 59, 0.95);
        }

        .product-details {
            width: min(720px, 100%);
            background: rgba(15, 23, 42, 0.92);
            border: 1px solid rgba(100, 116, 139, 0.18);
            border-radius: 1.5rem;
            padding: 2rem;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(14px);
        }

        .product-details img {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 1.25rem;
            border: 1px solid rgba(148, 163, 184, 0.15);
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.2);
            margin-bottom: 1.5rem;
        }

        .product-details h1 {
            margin: 0 0 0.75rem;
            font-size: clamp(2rem, 3vw, 2.8rem);
            line-height: 1.05;
        }

        .product-details p {
            margin: 0 0 1rem;
            color: var(--accent);
            font-size: 1.05rem;
            font-weight: 600;
        }

        .info {
            margin-bottom: 1.5rem;
            color: var(--muted);
            padding: 1rem 1.15rem;
            background: rgba(148, 163, 184, 0.08);
            border-radius: 1rem;
            border: 1px solid rgba(148, 163, 184, 0.1);
        }

        .actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .btn-edit,
        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 120px;
            padding: 0.85rem 1.3rem;
            border-radius: 999px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            text-decoration: none;
        }

        .btn-edit {
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.95), rgba(96, 165, 250, 0.9));
            color: #0f172a;
            border: 1px solid rgba(56, 189, 248, 0.35);
            box-shadow: 0 18px 30px rgba(56, 189, 248, 0.16);
        }

        .btn-delete {
            background: rgba(251, 113, 133, 0.18);
            color: #fee2e2;
            border: 1px solid rgba(251, 113, 133, 0.35);
            box-shadow: 0 18px 30px rgba(251, 113, 133, 0.12);
        }

        .btn-edit:hover,
        .btn-delete:hover {
            transform: translateY(-2px);
        }

        .delete-form {
            margin: 0;
        }

        @media (max-width: 640px) {
            body {
                padding: 1rem;
            }

            .btn-back {
                top: 1rem;
                left: 1rem;
                padding: 0.65rem 0.95rem;
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-edit,
            .btn-delete {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <a href="{{ route('products.index')}}" class="btn-back">Kthehu Pas</a>
    <div class="product-details">
            <img src="{{ $product['foto']}}" alt="{{ $product['emri']}}">
            <h1>{{ $product['emri']}}</h1>
            <p>Çmimi: {{ $product['cmimi']}} €</p>
            <div class="info">
                ID: {{ $product['id']}} <br>
            </div>
            <div class="actions">
                <a href="{{ route('products.edit', $product['id']) }}" class="btn-edit">Edito</a>
                <form action="{{ route('products.destroy', $product['id']) }}" method="POST" class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">Fshij</button>
                </form>
            </div>
    </div>
</body>
</html>