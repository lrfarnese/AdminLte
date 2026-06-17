<div class="card">

    <form action="{{ route('user.updateInterreses',$user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card-header">
        Interreses
    </div>
    <div class="card-body">
        @foreach (['Futebol','Jogos','Joias'] as $item)
            
            <div class="form-check">
                <input 
                class="form-check-input @error('interreses') is-invalid @enderror" 
                type="checkbox" 
                value="{{ $item }}" 
                name="interreses[][name]"
                @checked(in_array($item,$user->interreses()->pluck('name')->toArray()))
                >
                <label class="form-check-label" for="checkChecked">
                    {{ $item }}
                </label>

                @if ($loop->last)
                    @error('interreses')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>

        @endforeach
             @error('interreses')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Editar</button>
    </div>
    </form>
</div>
    

 

    