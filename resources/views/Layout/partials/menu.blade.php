<nav>
    <ul>
        <li><a href="{{ route('users.index') }}">Usuarios</a></li>
        <li><a href="{{ route('publicaciones.index') }}">Publicaciones</a></li>
    </ul>
</nav>

<style>
    nav {
        background-color: #107436b6;
        padding: 10px;
    }
    ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
    }
    li {
        margin-right: 15px;
    }
    a {
        text-decoration: none;
        color: #ffffff;
    }
    a:hover {
        color: #ffd700;
    }
</style>