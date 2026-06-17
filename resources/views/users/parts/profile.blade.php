<div class="card">

    <form action="{{ route('user.updateProfile',$user->id) }}" method="POST">
    @csrf
    @method('PUT')


    <div class="card-header">
        Perfil
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label for="" class="form-label">Tipo de pessoa</label>
            <select name="type" class="form-select @error('type') is-invalid @enderror">
               @foreach (['pj','pf'] as $type)
                    <option 
                    value="{{ $type }}"
                    @selected(old('type')===$type or $user?->profile?->type === $type)
                    >{{ $type }}</option>

               @endforeach
            </select>
            @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Endereço</label>
            <input 
            type="text" 
            value="{{ old('address') ?? $user?->profile?->address }}" 
            name="address" 
            class="form-control @error('address') is-invalid @enderror">
            @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Editar</button>
    </div>
    </form>
</div>
    

 

    