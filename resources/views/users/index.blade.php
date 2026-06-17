@extends('layouts.master')

@section('pagina-titulo','Usuários')
@section("page-action")
    <a href="{{ route('user.create') }}" class="btn btn-primary btm-sm">Adicionar</a>
@endsection
@section('conteudo')
@session('status')
    <div class="alert alert-success">
        {{ $value }}
    </div>
@endsession

    <form 
    action="{{ route('user.index') }}" 
    method="GET"
    class="mb-3"
    >
        @csrf
        <div class="input-group">
            <input 
                type="text" 
                class="form-control"
                name="keyword"
                placeholder="Pesquisa por nome ou email"
                value="{{ request()?->keyword }}"
            >
            <button type="submit" class="btn btn-primary">Pesquisar</button>
        </div>


    </form>

<table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nome</th>
      <th scope="col">Email</th>
      <th scope="col">Ações</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <a href="{{ route('user.edit', $user->id) }}" class="btn btn-primary btn-sm">
                    Editar
                </a>

                <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        Excluir
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
  </tbody>
</table>
{{ $users->links() }}
@endsection