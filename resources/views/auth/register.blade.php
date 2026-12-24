<h1>Cadastro de Usuário</h1>

@if (session('sucesso'))
    <p>{{ session('sucesso') }}</p>
@endif

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erro)
            <li>{{ $erro }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('register.store') }}">
    @csrf

    Nome:
    <input type="text" name="name" required>
    <br>

    E-mail:
    <input type="email" name="email" required>
    <br>

    Senha:
    <input type="password" name="password" required>
    <br>

    Confirmar senha:
    <input type="password" name="password_confirmation" required>
    <br>

    <button type="submit">Cadastrar</button>
</form>
