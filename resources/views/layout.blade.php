<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Catholic Shop - Ecommerce </title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
        <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
        @yield("script.js")
    </head>
    <body>
        <nav class="navbar navbar-light navbar-expand-md bg-light pl-5 pr-5 mb-5">
            <a href="#" class="navbar-brand">Catholic Shop</a>
            <div class="collapse navbar-collapse">
                <div class="navbar-nav">
                    <a class="nav-link" href="{{route('home')}}">HOME</a>
                    <a class="nav-link" href="{{route('categoria')}}">Categorias</a>
                    <a class="nav-link" href="{{route('cadastrar')}}">Cadastrar</a>
                    @if(!\Auth::user())
                          <a class="nav-link" href="{{route('logar')}}">Logar</a>
                    @else
                          <a class="nav-link" href="{{route('sair')}}">Logout</a>
                    @endif
                </div>
            </div>
            <!-- olhar aqui o icone dps -->
            <a href="{{ route('ver_carrinho')}}" class="btn btn-sm">TESTEE</a>
        </nav>

        <div class="container">
            <div class="row">
                @if(\Auth::user())
                    <div class="col-12">
                        <p class="text-right">Seja bem vindo, {{ \Auth::user()->nome }}. <a href="{{ route('sair')}}">Sair</a></p>
                    </div>

                @endif

                @if($message = Session::get("err"))
                    <div class="col-12">
                        <div class="alert alert-danger">{{ $message }}</div>
                    </div>
                @endif

                @if($message = Session::get("ok"))
                    <div class="col-12">
                        <div class="alert alert-success">{{ $message }}</div>
                    </div>
                @endif
                <!-- nessa div temos uma area que os arquivos irão adicionar conteúdo -->
               @yield("conteudo")
            </div>
        </div>
    </body>
</html>