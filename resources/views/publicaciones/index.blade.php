@extends('layout.layout')

@section('content')

    <h1>Lista de Publicaciones</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Contenido</th>
                <th>Categoría</th>
                <th>Autor</th>
                <th>Publicado en</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($publicaciones as $publicacion)
                <tr>
                    <td>{{ $publicacion->id }}</td>
                    <td>{{ $publicacion->title }}</td>
                    <td>{{ $publicacion->content }}</td>
                    <td>{{ $publicacion->category }}</td>
                    <td>{{ $publicacion->user_id }}</td>
                    <td>{{ $publicacion->published_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection