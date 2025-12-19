<div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
    {{ __('Esqueceu sua senha? Sem problemas. Basta nos informar seu endereço de e-mail e enviaremos um link para redefinição de senha que permitirá que você escolha uma nova') }}
</div>

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <!-- Email Address -->
    <div>
        <input id="email" class="block mt-1 w-full" type="email" name="email" value="Digite seu e-mail" placeholder="Digite seu e-mail" autofocus />
    </div>

    <div class="flex items-center justify-end mt-4">

        {{ __('Link para redefinição de senha de e-mail') }}
        <button type="submit">Enviar</button>
    </div>
</form>