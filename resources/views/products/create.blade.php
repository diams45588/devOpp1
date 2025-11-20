<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ajouter Produit</title>
</head>
<body>
    <h1>Ajouter un produit</h1>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div>
            <label>Nom</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>
        <div>
            <label>Prix</label>
            <input type="text" name="price" value="{{ old('price') }}">
        </div>
        <button type="submit">Ajouter</button>
    </form>

    <p><a href="{{ route('products.index') }}">Retour</a></p>
</body>
</html>
