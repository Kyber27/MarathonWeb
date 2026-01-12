<x-layout.app title="Login">
    <div class="login">
        <form action="{{route("login")}}" method="post">
            @csrf
            <input type="email" name="email" required placeholder="Email" /><br />
            <input type="password" name="password" required placeholder="Mot de passe" /><br />
            Rester connecté(e)<input type="checkbox" name="remember"   /><br />
            <input type="submit" /><br />
        </form>
    </div>
</x-layout.app>




