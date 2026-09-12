<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar / {{ config('store.name') }}</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: #f8f8f8;
            font-family: "Open Sans", "Helvetica Neue", Helvetica, Arial, sans-serif;
            color: #41362f;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .box {
            width: 380px;
            background: #fff;
            border: 1px solid #e3e3e3;
            padding: 28px 32px 24px;
        }
        .logo {
            background: #eb5202;
            margin: -28px -32px 22px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #fff;
            font-weight: 700;
        }
        .logo img { height: 46px; }
        h1 { font-size: 18px; font-weight: 400; margin: 0 0 18px; }
        label { display: block; font-size: 13px; margin: 12px 0 4px; }
        input {
            width: 100%;
            height: 36px;
            border: 1px solid #adadad;
            padding: 0 10px;
            font: inherit;
        }
        button {
            width: 100%;
            margin-top: 18px;
            height: 38px;
            background: #eb5202;
            border: 0;
            color: #fff;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #c74702; }
        .err { color: #e02b27; font-size: 13px; margin-top: 10px; }
        .hint { margin-top: 18px; font-size: 12px; color: #8a837f; line-height: 1.5; }
        footer { text-align: center; margin-top: 18px; font-size: 11px; color: #8a837f; }
    </style>
</head>
<body>
    <div>
        <form class="box" method="post" action="{{ route('admin.login') }}">
            @csrf
            <div class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('store.name') }}">
                <span>{{ config('store.name') }}</span>
            </div>
            <h1>Bem-vindo, faça login</h1>
            <label>E-mail
                <input name="username" type="email" value="{{ old('username') }}" autofocus required>
            </label>
            <label>Senha
                <input name="password" type="password" required>
            </label>
            <label style="display:flex;align-items:center;gap:8px;margin-top:10px;">
                <input type="checkbox" name="remember" value="1" style="width:auto;height:auto;">
                Lembrar de mim
            </label>
            @error('username')
                <div class="err">{{ $message }}</div>
            @enderror
            <button type="submit">Entrar</button>
        </form>
        <footer>© {{ date('Y') }} {{ config('store.name') }}. Todos os direitos reservados.</footer>
    </div>
</body>
</html>
