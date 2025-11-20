<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Éditer Produit</title>
</head>
<body>
    <h1>Éditer le produit</h1>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Nom</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}">
        </div>
        <div>
            <label>Prix</label>
            <input type="text" name="price" value="{{ old('price', $product->price) }}">
        </div>
        <button type="submit">Mettre à jour</button>
    </form>

    <p><a href="{{ route('products.index') }}">Retour</a></p>
</body>
</html>
