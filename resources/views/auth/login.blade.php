<h1>Login</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erro)
            <li>{{ $erro }}</li>
        @endforeach
    </ul>
@endif

@if (session('sucesso'))
    <p>{{ session('sucesso') }}</p>
@endif

<form method="POST" action="{{ route('login.authenticate') }}">
    @csrf

    E-mail:
    <input type="email" name="email" value="{{ old('email') }}" required>
    <br>

    Senha:
    <input type="password" name="password" required>
    <br>

    <button type="submit">Entrar</button>
</form>

<a href="{{ route('register') }}">Criar conta</a>
