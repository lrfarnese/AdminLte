<div class="card">

    <form action="{{ route('user.update',$user->id) }}" method="POST">
    @csrf
    @method('PUT')


    <div class="card-header">
        Dados Básicos
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label for="" class="form-label">Nome</label>
            <input 
            type="text" 
            value="{{ old('name') ?? $user->name }}" 
            name="name" 
            class="form-control @error('name') is-invalid @enderror" 
            aria-describedby=""
            >
            @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input 
            type="email" 
            value="{{ old('email') ?? $user->email }}" 
            name="email" 
            class="form-control @error('email') is-invalid @enderror">
            @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Senha</label>
            <input 
            name="password"
            type="password" 
            class="form-control @error('password') is-invalid @enderror" 
            >
             @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Editar</button>
    </div>
    </form>
</div>
    

 

    