<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Produits</title>
</head>
<body>
    <h1>Produits</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('products.create') }}">Ajouter un produit</a>

    <table border="1" cellpadding="8" cellspacing="0" style="margin-top:10px">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ number_format($p->price, 2, ',', ' ') }} </td>
                <td>
                    <a href="{{ route('products.edit', $p) }}">Éditer</a>
                    <form action="{{ route('products.destroy', $p) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Aucun produit</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
