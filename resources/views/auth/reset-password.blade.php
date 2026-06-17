@extends('layouts.auth')


@section('body-class','register-page')
@section('conteudo')
        <div class="register-box">
      <div class="register-logo">
        <a href="../index2.html"><b>Farnese</b>Web</a>
      </div>
      <!-- /.register-logo -->
      <div class="card">
        <div class="card-body register-card-body">

          <form action="{{ route('password.update') }}" method="post">
            @csrf

            <input type="hidden" name="token" value="{{ request()->token }}">
            <div class="input-group mb-3">
              <input type="email" value="{{ request()->email }}" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" />
              <div class="input-group-text">
                <span class="bi bi-envelope"></span>
              </div>
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
             @enderror
            </div>
            <div class="input-group mb-3">
              <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Senha" />
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
              @error('password')
                 <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="input-group mb-3">
              <input type="password"name="password_confirmation" class="form-control" placeholder="Confirmar Senha" />
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            <!--begin::Row-->
            <div class="row ">
              <!-- /.col -->
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-primary">Alterar Senha</button>
                </div>
            
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </form>


          <!-- /.social-auth-links -->

          <p class="mb-0 text-center">
            <a href="{{ route('login') }}" class="text-center">Voltar para o login</a>
          </p>
        </div>
        <!-- /.register-card-body -->
      </div>
    </div>
@endsection