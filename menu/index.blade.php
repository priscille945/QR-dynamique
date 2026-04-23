<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Menu QR - {{ $qrCode->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Gestion des articles : {{ $qrCode->name }}</h1>
        <a href="{{ route('dashboard') }}" class="btn">Retour au Dashboard</a>

        <p style="color:red;">TEST : {{ strlen($qrCodeImage ?? 'VIDE') }}</p>

        <div style="border:3px solid red; padding:20px;">
            {!! $qrCodeImage !!}
        </div>

        <div class="card" style="margin-top: 20px;">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menuItems as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->price }} FCFA</td>
                        <td>
                            @if($item->is_available)
                                <span style="color: green;">En stock</span>
                            @else
                                <span style="color: red;">Rupture</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('menu.toggle', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn">
                                    {{ $item->is_available ? 'Mettre en rupture' : 'Remettre en stock' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>